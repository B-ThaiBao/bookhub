INSERT INTO roles (name, permissions) VALUES 
('READER', 'READ:CATEGORIES,READ:PRODUCTS,READ:AUTHORS,READ:STORES'),
('ADMIN', 'READ:CATEGORIES,READ:PRODUCTS,READ:AUTHORS,READ:STORES,WRITE:CATEGORIES,WRITE:PRODUCTS,WRITE:AUTHORS,WRITE:STORES');

INSERT INTO categories (name) VALUES
('Fiction'),
('Non-Fiction'),
('Science & Technology'),
('Self-Help'),
('Biography & Memoir'),
('Business & Economics'),
('Health & Wellness'),
('Philosophy'),
('Psychology'),
('Travel'),
('Art & Design'),
('History'),
('Education'),
('Children & Young Adult'),
('Poetry'),
('Religion & Spirituality'),
('Cooking & Food'),
('Mystery & Thriller'),
('Romance'),
('Fantasy & Adventure');

INSERT INTO authors (name, slug, bio) VALUES
('George Orwell', 'george-orwell', 'British novelist and essayist known for political satire and dystopian themes, notably in "1984" and "Animal Farm".'),
('Haruki Murakami', 'haruki-murakami', 'Japanese author blending magical realism with pop culture and solitude; works include "Kafka on the Shore" and "Norwegian Wood".'),
('Jane Austen', 'jane-austen', 'English novelist famed for sharp social commentary and romance in "Pride and Prejudice" and "Emma".'),
('J.K. Rowling', 'jk-rowling', 'British writer best known for the Harry Potter series, which reshaped modern fantasy for young readers.'),
('Ernest Hemingway', 'ernest-hemingway', 'American author known for economical prose and themes of courage and loss; Nobel laureate, wrote "The Old Man and the Sea".'),
('F. Scott Fitzgerald', 'f-scott-fitzgerald', 'American novelist of the Jazz Age, renowned for "The Great Gatsby" and explorations of wealth and desire.'),
('Leo Tolstoy', 'leo-tolstoy', 'Russian writer whose epics "War and Peace" and "Anna Karenina" probe morality, history, and the human condition.'),
('Mark Twain', 'mark-twain', 'American humorist and satirist, author of "Adventures of Huckleberry Finn" and "The Adventures of Tom Sawyer".'),
('Virginia Woolf', 'virginia-woolf', 'Modernist English writer pioneering stream-of-consciousness narratives in "Mrs Dalloway" and "To the Lighthouse".'),
('Gabriel García Márquez', 'gabriel-garcia-marquez', 'Colombian Nobel laureate who popularized magical realism with "One Hundred Years of Solitude".'),
('Paulo Coelho', 'paulo-coelho', 'Brazilian novelist of spiritual quests and parables, best known for "The Alchemist".'),
('Margaret Atwood', 'margaret-atwood', 'Canadian author exploring power and identity; wrote "The Handmaid\'s Tale" and "Oryx and Crake".'),
('Stephen King', 'stephen-king', 'Prolific American writer of horror and suspense, author of "It", "The Shining", and "Misery".'),
('Agatha Christie', 'agatha-christie', 'Queen of crime fiction, creator of Hercule Poirot and Miss Marple; famed for intricate mysteries.'),
('Yuval Noah Harari', 'yuval-noah-harari', 'Israeli historian and thinker, author of "Sapiens", "Homo Deus", and "21 Lessons for the 21st Century".');

INSERT INTO products
(title, subtitle, slug, author_id, store_id, description, price, published_at)
VALUES
('The Quiet Library', 'A journey through hidden stacks', 'the-quiet-library', 3, 1,
 'An intimate look at the rituals of reading and the spaces that protect them.', 129000.00, '2024-11-05 10:00:00'),

('Midnight Pages', 'Notes from a sleepless reader', 'midnight-pages', 7, 4,
 'Essays on books that keep us awake and the ideas that won’t let go.', 99000.00, '2025-01-12 09:15:00'),

('Ink & Silence', NULL, 'ink-and-silence', 1, 2,
 'Short stories about lives quietly reshaped by a single paragraph.', 115000.00, '2025-02-08 14:30:00'),

('Bookmarks of the Heart', 'On memory and marginalia', 'bookmarks-of-the-heart', 12, 9,
 'A reflective guide to annotating, remembering, and revisiting the books we love.', 145000.00, '2024-12-22 08:45:00'),

('Atlas of Small Bookstores', 'A field guide', 'atlas-of-small-bookstores', 6, 3,
 'Photo essays and interviews from independent shops across the country.', 179000.00, '2025-03-01 16:10:00'),

('Reading the Rain', NULL, 'reading-the-rain', 4, 10,
 'Poetic vignettes that pair rainy days with life-changing chapters.', 89000.00, '2023-10-14 11:00:00'),

('Paper Worlds', 'Building a reading habit that lasts', 'paper-worlds', 9, 5,
 'A practical framework for daily reading, focus, and joyful learning.', 139000.00, '2025-04-04 07:50:00'),

('Shelf Life', 'What our bookcases say about us', 'shelf-life', 2, 8,
 'Cultural commentary on collecting, curating, and letting go of books.', 125000.00, '2024-09-18 13:25:00'),

('The Marginalia Club', NULL, 'the-marginalia-club', 15, 6,
 'A novel about a secret society whose members communicate only in book margins.', 152000.00, '2025-05-09 19:05:00'),

('Letters to a Future Reader', 'Notes for the next you', 'letters-to-a-future-reader', 8, 1,
 'Gentle letters that help you read with intention—and write your own.', 99000.00, '2024-06-02 09:05:00'),

('Spine & Soul', 'Healthier habits through books', 'spine-and-soul', 10, 7,
 'How reading posture, pacing, and selection shape both body and mind.', 132000.00, '2025-02-21 12:40:00'),

('Footnotes at Dawn', NULL, 'footnotes-at-dawn', 11, 2,
 'A memoir in footnotes about scholarship, curiosity, and beginning again.', 118000.00, '2024-08-27 06:30:00'),

('Between Chapters', 'Finding stillness in a noisy world', 'between-chapters', 5, 9,
 'Mindful practices to turn short breaks into meaningful reading time.', 109000.00, '2025-03-18 15:00:00'),

('The Reader’s Map', 'Plotting your learning path', 'the-readers-map', 14, 4,
 'Design a personal syllabus that blends fiction, non-fiction, and craft.', 169000.00, '2025-01-29 10:20:00'),

('Glow of the Desk Lamp', NULL, 'glow-of-the-desk-lamp', 13, 3,
 'Night essays on companionship, solitude, and the books that stay.', 95000.00, '2024-10-30 20:10:00');

INSERT INTO product_categories (product_id, category_id) VALUES
(1, 1),
(1, 5),
(2, 3),
(2, 8),
(3, 2),
(3, 11),
(3, 17),
(4, 4),
(4, 15),
(5, 6),
(5, 19),
(6, 7),
(6, 10),
(7, 9),
(7, 14),
(8, 12),
(8, 20),
(9, 13),
(9, 18),
(10, 1),
(10, 3),
(11, 2),
(11, 16),
(12, 4),
(12, 17),
(13, 5),
(13, 8),
(14, 6),
(15, 7),
(15, 9);

INSERT INTO stores (name, slug, phone, email, address, postcode, latitude, longitude) VALUES
('Bookhub Saigon - District 1',   'bookhub-saigon-d1',        '028-3822-3344', 'd1@bookhub.vn',          '123 Le Loi, District 1, Ho Chi Minh City', '700000', 10.776889, 106.700806),
('Bookhub Saigon - District 3',   'bookhub-saigon-d3',        '028-3930-5566', 'd3@bookhub.vn',          '45 Pasteur, District 3, Ho Chi Minh City', '700000', 10.782046, 106.695055),
('Bookhub Thu Duc',               'bookhub-thu-duc',          '028-3722-8899', 'thuduc@bookhub.vn',      '268 Vo Van Ngan, Thu Duc City, Ho Chi Minh City', '700000', 10.850000, 106.769000),
('Bookhub Da Nang - Hai Chau',    'bookhub-da-nang-hai-chau', '0236-355-7799', 'danang@bookhub.vn',      '42 Bach Dang, Hai Chau, Da Nang',           '550000', 16.067780, 108.220830),
('Bookhub Ha Noi - Hoan Kiem',    'bookhub-ha-noi-hoan-kiem', '024-3933-6688', 'hanoi-hk@bookhub.vn',    '8 Trang Tien, Hoan Kiem, Ha Noi',           '100000', 21.025824, 105.854179),
('Bookhub Ha Noi - Cau Giay',     'bookhub-ha-noi-cau-giay',  '024-3795-2244', 'hanoi-cg@bookhub.vn',    '1 Tran Thai Tong, Cau Giay, Ha Noi',        '100000', 21.030000, 105.780000),
('Bookhub Hai Phong - Le Chan',   'bookhub-hai-phong-le-chan','0225-3822-9988','haiphong@bookhub.vn',    '12 Me Linh, Le Chan, Hai Phong',            '180000', 20.844911, 106.688084),
('Bookhub Can Tho - Ninh Kieu',   'bookhub-can-tho-ninh-kieu','0292-3811-2233','cantho@bookhub.vn',      '1 Hai Ba Trung, Ninh Kieu, Can Tho',        '900000', 10.034268, 105.787544),
('Bookhub Hue - Phu Hoi',         'bookhub-hue-phu-hoi',      '0234-3822-5566','hue@bookhub.vn',         '50 Le Loi, Phu Hoi, Hue',                    '530000', 16.463713, 107.590866),
('Bookhub Nha Trang - Loc Tho',   'bookhub-nha-trang-loc-tho','0258-3812-8899','nhatrang@bookhub.vn',    '1 Tran Phu, Loc Tho, Nha Trang',            '650000', 12.238791, 109.196749);

INSERT INTO feedbacks (name, email, subject, message) VALUES 
('Bui Thai Bao', 'thaibaodeptrai@gmail.com', 'Feedback the website', "Your website so good and very useful");
