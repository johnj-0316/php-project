INSERT INTO categories (name, description, display_order)
VALUES
    ('Main Dishes', 'Filling meals and restaurant favorites.', 1),
    ('Sides & Soups', 'Smaller plates, salads, and soups.', 2),
    ('Breakfast', 'Breakfast and brunch favorites.', 3),
    ('Desserts', 'Cakes, frozen treats, and baked sweets.', 4),
    ('Drinks', 'Hot and cold beverages.', 5)
ON CONFLICT (name) DO UPDATE SET
    description = EXCLUDED.description,
    display_order = EXCLUDED.display_order,
    is_active = TRUE;

WITH catalog_seed (
    category_name,
    name,
    description,
    price,
    stock_quantity,
    image_url,
    allergen_info
) AS (
    VALUES
        (
            'Main Dishes',
            'Classic Cheeseburger',
            'Grilled beef patties with cheese, lettuce, tomato, onion, pickles, and house sauce.',
            12.99,
            30,
            'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, gluten, and sesame.'
        ),
        (
            'Main Dishes',
            'Margherita Pizza',
            'Stone-baked pizza topped with tomato sauce, mozzarella, and fresh basil.',
            14.99,
            25,
            'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy and gluten.'
        ),
        (
            'Main Dishes',
            'Street Tacos',
            'Three corn tortillas filled with seasoned meat, vegetables, salsa, and fresh lime.',
            11.49,
            35,
            'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=800&h=800&q=80',
            'May contain dairy.'
        ),
        (
            'Main Dishes',
            'Pesto Pasta',
            'Farfalle pasta tossed with basil pesto, cherry tomatoes, and leafy greens.',
            13.49,
            25,
            'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, gluten, and tree nuts.'
        ),
        (
            'Main Dishes',
            'Crispy Fried Chicken',
            'Golden, seasoned fried chicken served crisp and juicy.',
            13.99,
            30,
            'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains gluten. May contain dairy and eggs.'
        ),
        (
            'Main Dishes',
            'Grilled Salmon',
            'Grilled salmon fillet served over greens with a fresh vegetable relish.',
            17.99,
            20,
            'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains fish.'
        ),
        (
            'Sides & Soups',
            'Caesar Salad',
            'Crisp romaine, tomatoes, parmesan, crunchy croutons, and Caesar dressing.',
            8.49,
            25,
            'https://images.unsplash.com/photo-1546793665-c74683f339c1?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, fish, and gluten.'
        ),
        (
            'Sides & Soups',
            'Tomato Soup',
            'Smooth tomato soup finished with herbs, seeds, and a touch of cream.',
            6.49,
            25,
            'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy.'
        ),
        (
            'Sides & Soups',
            'Parmesan Fries',
            'Crispy french fries topped with grated parmesan and herbs.',
            5.99,
            40,
            'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy.'
        ),
        (
            'Sides & Soups',
            'Grilled Cheese',
            'Toasted bread filled with melted cheese and a lightly seasoned spread.',
            7.49,
            30,
            'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy and gluten.'
        ),
        (
            'Breakfast',
            'Blueberry Pancakes',
            'A warm stack of pancakes with blueberries, banana, and maple syrup.',
            9.49,
            25,
            'https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, and gluten.'
        ),
        (
            'Breakfast',
            'Belgian Waffles',
            'Golden Belgian waffles served with blueberries and syrup.',
            9.99,
            25,
            'https://images.unsplash.com/photo-1562376552-0d160a2f238d?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, and gluten.'
        ),
        (
            'Breakfast',
            'Avocado Toast',
            'Whole-grain toast topped with fresh avocado and served with a soft-boiled egg.',
            10.49,
            25,
            'https://images.unsplash.com/photo-1541519227354-08fa5d50c44d?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains eggs and gluten.'
        ),
        (
            'Desserts',
            'Raspberry Layer Cake',
            'Vanilla layer cake filled and topped with fresh raspberries.',
            6.99,
            20,
            'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, and gluten.'
        ),
        (
            'Desserts',
            'Chocolate Brownie',
            'Rich chocolate brownie finished with a warm chocolate drizzle.',
            4.99,
            30,
            'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, and gluten.'
        ),
        (
            'Desserts',
            'Ice Cream Cone',
            'A crisp waffle cone with two scoops of creamy seasonal ice cream.',
            5.49,
            30,
            'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy and gluten.'
        ),
        (
            'Desserts',
            'Chocolate Sprinkle Donut',
            'A soft raised donut with chocolate icing and colorful sprinkles.',
            3.49,
            35,
            'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy, eggs, and gluten.'
        ),
        (
            'Drinks',
            'Fresh Brewed Coffee',
            'Freshly brewed coffee, available hot or iced.',
            3.49,
            50,
            'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&h=800&q=80',
            'Dairy may be added on request.'
        ),
        (
            'Drinks',
            'House Lemonade',
            'Chilled lemonade made with fresh citrus and a touch of rosemary.',
            3.99,
            40,
            'https://images.unsplash.com/photo-1523371054106-bbf80586c38c?auto=format&fit=crop&w=800&h=800&q=80',
            NULL
        ),
        (
            'Drinks',
            'Berry Smoothie',
            'A blended fruit smoothie with berries, banana, and oats.',
            5.99,
            30,
            'https://images.unsplash.com/photo-1505252585461-04db1eb84625?auto=format&fit=crop&w=800&h=800&q=80',
            'Contains dairy. May contain gluten.'
        )
)
INSERT INTO products (
    category_id,
    name,
    description,
    price,
    stock_quantity,
    image_url,
    allergen_info,
    is_available
)
SELECT
    categories.id,
    catalog_seed.name,
    catalog_seed.description,
    catalog_seed.price,
    catalog_seed.stock_quantity,
    catalog_seed.image_url,
    catalog_seed.allergen_info,
    TRUE
FROM catalog_seed
JOIN categories ON categories.name = catalog_seed.category_name
WHERE NOT EXISTS (
    SELECT 1
    FROM products
    WHERE products.name = catalog_seed.name
);

