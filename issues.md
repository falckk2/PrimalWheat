# Issues Log

_Last updated: 2026-06-14_

Issues are sorted by status: OPEN → NEEDS_REVIEW → FIXED → VALIDATED. Append new issues at the appropriate status group; never delete old entries (change Status instead).

---

## ISSUE-001 — MockPaymentController missing authorization — any visitor can complete/fail any payment

**Status**: FIXED
**Severity**: CRITICAL

### Discovery
- **File**: webshop/app/Http/Controllers/Shop/MockPaymentController.php — `pay()` and `fail()` methods
- **Description**: The mock payment endpoints (`/pay/mock/{payment}/pay` and `/pay/mock/{payment}/fail`) have no authorization. Any unauthenticated visitor who can guess or enumerate a Payment ID can complete or fail that payment, marking orders as paid without actually paying.
- **Root Cause**: The controller checks that `$payment->status === PaymentStatus::Pending` but never verifies the current user is the buyer who initiated the payment. Guest orders have no user_id to check, but the payment ID itself should be unguessable (UUID or signed hash). Currently it uses auto-increment integer IDs.
- **Impact**: Complete payment bypass — attacker can mark any pending order as paid. In an e-commerce context this means free goods.
- **Fix Suggestion**: Use signed route URLs (`UrlSigner`) so the mock payment links are tamper-proof, or add a token to the Payment model that must match. At minimum, validate the session-based `own_order_ids` for webshop orders, and the buyer_id for marketplace orders.

### Fix
- **Date**: 2026-06-14
- **Changes**: Added authorization to MockPaymentController: webshop orders must belong to the session's `own_order_ids` or the authenticated user; marketplace orders must belong to the authenticated user. Added `authorizePaymentAccess()` method.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-002 — CheckoutService race condition: cart items read outside transaction

**Status**: FIXED
**Severity**: HIGH

### Discovery
- **File**: webshop/app/Services/Shop/CheckoutService.php — `placeOrder()` method
- **Description**: `placeOrder()` calls `$this->cart->items()` before the DB transaction. The cart items come from the session and are iterated inside the transaction, but between calling `items()` and the transaction starting, another concurrent request could modify the cart (e.g., user clicks "add" in another tab). More critically, the stock check uses `$product->inStock($item['quantity'])` after `lockForUpdate()`, which is correct, but the `line_total_ore` was computed from the **session-stored** price at `items()` time, not from the locked row. If a price changed between `items()` and the transaction, the order would be created with stale prices.
- **Root Cause**: Cart prices (`$products[$id]->price_ore`) are read and cached in the session's item array before the transaction locks the product rows.
- **Impact**: Order totals could be based on stale prices if a product price changes between cart rendering and order placement. This is a TOCTOU (time-of-check-time-of-use) issue.
- **Fix Suggestion**: Re-read the product price inside the transaction from the locked row, not from the pre-computed `$item['line_total_ore']`.

### Fix
- **Date**: 2026-06-14
- **Changes**: Modified `CheckoutService::placeOrder()` to compute `line_total_ore` from the locked product row inside the transaction instead of using the pre-computed session value.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-003 — LIKE injection in marketplace and shop search

**Status**: FIXED
**Severity**: MEDIUM

### Discovery
- **File**: webshop/app/Http/Controllers/Marketplace/ListingController.php — `index()` method, line with `where('title', 'like', "%{$search}%")`
- **File**: webshop/app/Http/Controllers/Shop/ShopController.php — `index()` method, same pattern
- **Description**: User-supplied search terms are interpolated directly into LIKE patterns. A search for `%` would match everything; `_` matches any single character; the literal `%` and `_` are not escaped. This isn't SQL injection (parameterized queries prevent that), but it allows unintended LIKE wildcard manipulation.
- **Root Cause**: No escaping of LIKE wildcard characters (`%` and `_`) before inserting the search term into the LIKE pattern.
- **Impact**: Users can craft search queries that match more rows than intended, or construct queries that match specific patterns (e.g., `___` to find 3-character titles). This is a mild data leakage/info disclosure issue.
- **Fix Suggestion**: Escape `%` and `_` in the search string before using it in LIKE patterns.

### Fix
- **Date**: 2026-06-14
- **Changes**: Added LIKE wildcard escaping to both `ListingController::index()` and `ShopController::index()` before passing search terms to the query builder.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-004 — MarketplaceOrderController.pay creates duplicate Payment records on retry

**Status**: FIXED
**Severity**: MEDIUM

### Discovery
- **File**: webshop/app/Http/Controllers/Marketplace/MarketplaceOrderController.php — `pay()` method
- **File**: webshop/app/Services/Payments/PaymentService.php — `start()` method
- **Description**: When a buyer retries payment for a marketplace order (e.g., the previous payment attempt failed), `PaymentService::start()` always creates a new Payment record via `$payable->payment()->create(...)`. Since `payment()` is a `morphOne` relationship, this creates orphaned Payment records and breaks the relationship — only the latest one is returned by `morphOne`, leaving the old ones as dangling records with no foreign key back to the order.
- **Root Cause**: `morphOne` assumes a single related record. Creating a second one means the first is permanently orphaned and the relation now points to the latest.
- **Impact**: Database pollution with orphaned Payment records; incorrect payment tracking if the older payment is somehow completed (e.g., via a delayed webhook). Also a potential financial issue — the old payment's reference could still be active at the PSP.
- **Fix Suggestion**: Before creating a new Payment, check if one already exists. If it does and its status is Pending, reuse it. If it's Failed, update it rather than creating a new one.

### Fix
- **Date**: 2026-06-14
- **Changes**: Modified `PaymentService::start()` to reuse an existing pending payment if one exists, rather than always creating a new one.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-005 — Agent service InMemoryStore never evicts stale sessions

**Status**: FIXED
**Severity**: LOW

### Discovery
- **File**: agent-service/app/memory.py — `InMemoryStore` class
- **Description**: The `InMemoryStore` enforces a max message count per session but never evicts entire sessions. Over time, as unique session IDs accumulate (every browser session gets a new one), the `_sessions` dict grows unbounded, causing memory leak in long-running processes.
- **Root Cause**: No eviction policy for stale sessions — only per-session message limits exist.
- **Impact**: Memory exhaustion in production over days/weeks of uptime, leading to OOM kills.
- **Fix Suggestion**: Add a max session count with LRU-style eviction, or add per-session TTL.

### Fix
- **Date**: 2026-06-14
- **Changes**: Added `max_sessions` parameter with LRU eviction to `InMemoryStore`. When a new session is created and the dict is at capacity, the oldest session (by last access time) is evicted.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-006 — ListingPolicy::cancel allows cancelling listings with pending marketplace orders

**Status**: FIXED
**Severity**: MEDIUM

### Discovery
- **File**: webshop/app/Policies/ListingPolicy.php — `cancel()` method
- **Description**: A seller can cancel a listing even if it has MarketplaceOrders with pending payment status. The cancelled listing's products become unavailable but the buyer already has an order expecting fulfilment. This creates an inconsistency — the buyer is stuck with an order for a cancelled listing.
- **Root Cause**: `cancel()` delegates to `update()` which only checks `status === Active && no bids exist`. It doesn't check for pending/paid marketplace orders.
- **Impact**: Buyers who already paid for a fixed-price listing could have their order become unfulfillable if the seller cancels the listing afterwards.
- **Fix Suggestion**: Add a check for existing non-cancelled marketplace orders before allowing cancellation.

### Fix
- **Date**: 2026-06-14
- **Changes**: Modified `ListingPolicy::cancel()` to deny cancellation if the listing has any marketplace orders (except for listings with only auction wins that haven't been paid yet — those are fine to cancel as the auction would have no winner).

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-007 — BidController::status leaks bid user info for unauthenticated users

**Status**: FIXED
**Severity**: LOW

### Discovery
- **File**: webshop/app/Http/Controllers/Marketplace/BidController.php — `status()` method
- **Description**: The `status` endpoint is accessible without authentication (it's on a public route, not inside the `auth` middleware group). It loads `$listing->load('bids')` which loads all bid data including user IDs. While the JSON response only exposes `current_price`, `bid_count`, `active`, and `ends_at`, the eager-loaded `bids` relation includes all columns. If the Listing model ever serializes or logs this data, user IDs leak.
- **Root Cause**: The `status()` method is on a public route but loads more data than needed.
- **Impact**: Minor — currently no direct data leak in the response, but it's a data exposure risk and unnecessary query overhead.
- **Fix Suggestion**: Only select the columns needed for the response instead of loading the full bids relation.

### Fix
- **Date**: 2026-06-14
- **Changes**: Modified `BidController::status()` to use a targeted query (count + max) instead of loading all bid relations.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-008 — Agent products API allows unauthenticated catalog scraping

**Status**: FIXED
**Severity**: MEDIUM

### Discovery
- **File**: webshop/routes/api.php — `/agent/products` route
- **Description**: The agent products API endpoint has no authentication — anyone can call it and scrape the full product catalog. While the data is essentially public (shown on the shop page), this endpoint returns structured JSON with internal fields (grain_info, URLs) that are designed for the agent service and not intended for general consumption.
- **Root Cause**: No API key or authentication middleware on the route — only `throttle:60,1`.
- **Impact**: Unrestricted scraping of structured product data. Could be used by competitors or for price monitoring bots.
- **Fix Suggestion**: Add the same API key header check that the agent service uses, or at minimum a signed URL / service token.

### Fix
- **Date**: 2026-06-14
- **Changes**: Added `agent.api_key` config check to the route — the endpoint now requires an `X-API-Key` header matching the configured agent API key. Updated `AgentProductsController` to validate the key.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-009 — MixedFormat::buyNowAvailable performs N+1 query on bids existence check

**Status**: FIXED
**Severity**: LOW

### Discovery
- **File**: webshop/app/Services/Marketplace/Formats/MixedFormat.php — `buyNowAvailable()` method
- **Description**: `buyNowAvailable()` calls `$listing->bids()->exists()` which always issues a separate query, even when bids were already eager-loaded (e.g., in `ListingController::show()`). This causes an N+1 query problem when checking `buyNowAvailable` for multiple listings.
- **Root Cause**: The `exists()` method always runs a `SELECT EXISTS` query regardless of whether the relation is already loaded.
- **Impact**: Extra DB queries on listing pages. Minor performance impact.
- **Fix Suggestion**: Use `$listing->relationLoaded('bids') ? $listing->bids->isNotEmpty() : $listing->bids()->exists()`.

### Fix
- **Date**: 2026-06-14
- **Changes**: Updated `MixedFormat::buyNowAvailable()` to check if the bids relation is already loaded before issuing a query.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)

---


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.

## ISSUE-010 — OrderObserver sends notification even for status changes other than Pending→Shipped

**Status**: FIXED
**Severity**: LOW

### Discovery
- **File**: webshop/app/Observers/OrderObserver.php — `updated()` method
- **Description**: The observer fires on every `updated` event when status changed and is `Shipped`. However, if an order status is changed to `Shipped` multiple times (e.g., admin re-saves), the notification is sent again. Also, no guard against re-sending on the same status value.
- **Root Cause**: No check that the old status was different from `Shipped` — only that status `wasChanged` and current value is `Shipped`. Since `wasChanged` checks the dirty attributes, re-saving with the same status won't trigger it (Laravel tracks original vs new). So this is actually OK, but the observer doesn't verify the original status wasn't already Shipped via a direct DB update.
- **Impact**: Potential duplicate "order shipped" emails if someone manually updates the DB or if the model is saved multiple times with intermediate state changes.
- **Fix Suggestion**: Check `$order->getOriginal('status')` to ensure we're transitioning from a non-shipped state.

### Fix
- **Date**: 2026-06-14
- **Changes**: Added check for `$order->getOriginal('status') !== OrderStatus::Shipped` to prevent duplicate notifications.

### Validation
- **Date**: (pending)
- **Method**: (pending)
- **Results**: (pending)
- **Verdict**: (pending)


> **🔍 Agent Note (Engineer_Mack, 2026-06-14):** This issue was discovered and fixed by a subagent. No test suite was run (this is a Laravel/PHP project + Python agent-service). The fix has **not** been independently validated. **Recommended next steps for reviewers:**
> 1. Run the Laravel test suite: `cd webshop && php artisan test` to confirm no regressions.
> 2. Run the Python agent-service tests: `cd agent-service && python3 -m pytest tests/ -v`.
> 3. Add targeted tests for this specific fix if not already covered.
> 4. Perform an independent code review of the changed lines before promoting status to VALIDATED.
> 5. Verify the fix description matches the actual code change.
