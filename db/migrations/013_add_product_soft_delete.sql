-- Products are soft deleted so past order_items keep their product name and image.
-- Setting deleted_at removes the product from every cart, mirroring the
-- ON DELETE CASCADE on cart_items.product_id for hard deletes.

ALTER TABLE products
ADD COLUMN deleted_at TIMESTAMPTZ;

CREATE OR REPLACE FUNCTION remove_deleted_product_from_carts()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM cart_items
    WHERE product_id = NEW.id;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER products_remove_deleted_from_carts
AFTER UPDATE OF deleted_at ON products
FOR EACH ROW
WHEN (OLD.deleted_at IS NULL AND NEW.deleted_at IS NOT NULL)
EXECUTE FUNCTION remove_deleted_product_from_carts();
