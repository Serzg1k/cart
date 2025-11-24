## Summary
### Stability of the current implementation

The cart is implemented as a separate business-logic layer (CartManager + MergeCartOnLogin listener), while controllers act as thin entry points that just delegate to the service. This gives a few stability advantages:


- **Consistent data model**
    - Normalized tables: `products`, `users`, `carts`, `cart_items`.
    - Foreign keys between all core entities.
    - Unique index on `cart_items (cart_id, product_id)` to guarantee a single row per product in a cart and avoid duplication.

- **Data integrity**
    - Cart mutations (add/update/remove/clear/merge) are wrapped in database transactions to prevent inconsistent state on concurrent requests.
    - Foreign key constraints ensure there are no orphaned records (and can be tuned with `restrictOnDelete`/`cascadeOnDelete` depending on the business rules).

- **Guest vs authenticated carts**
    - Guests get a database-backed cart identified by a `guest_token` stored in a `cart_token` cookie (not tied to the session id).
    - Authenticated users have carts bound to `user_id`.
    - On login, a listener merges the guest cart into the user’s cart (or attaches it), so items are not lost.

- **Validation and boundaries**
    - HTTP input is validated via `FormRequest` classes (`AddToCartRequest`, `UpdateCartItemRequest`), ensuring:
        - product IDs exist,
        - quantities are within a safe range,
        - bad payloads are rejected before touching business logic.

In this state the code should work stably for a demo / small shop.  
For production-grade stability the project is still missing:

- **Automated tests**
    - Unit tests for `CartManager` (merging carts, quantity edge cases, handling deleted/disabled products, etc.).
    - Feature tests for flows like “guest → add items → login → cart preserved”, concurrent updates, invalid inputs.

- **Logging and monitoring**
    - Logging cart merge failures, invalid cart tokens, transaction errors.
    - Basic metrics to see how often carts are created, merged, abandoned.

- **Edge-case handling**
    - Behaviour when the `cart_token` cookie points to a cart that has been cleaned up or marked as abandoned.
    - Behaviour when products in the cart become inactive or are removed.
    - Strategy for cleaning up very old carts.
