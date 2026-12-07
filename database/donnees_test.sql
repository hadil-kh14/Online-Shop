
USE boutique;

INSERT INTO client
(nom, prenom, email, password_hash, adresse, telephone)
VALUES
('Ben Ali', 'Sara', 'sara@gmail.com', '$2y$10$byP.XpeQZfDd687wgQZj1OIkx06iIRjanTUABPhlxE7LWzPvXlPPO',
 'Tunis', '20111222'),

('Trabelsi', 'Amira', 'amira@gmail.com', '$2y$10$byP.XpeQZfDd687wgQZj1OIkx06iIRjanTUABPhlxE7LWzPvXlPPO',
 'Sfax', '22123456'),

('Khalil', 'Meriem', 'meriem@gmail.com', '$2y$10$byP.XpeQZfDd687wgQZj1OIkx06iIRjanTUABPhlxE7LWzPvXlPPO',
 'Sousse', '55123456');

SELECT id, nom, prenom, email FROM client;

INSERT INTO categorie (nom, description) VALUES
('Robes', 'Collection de robes'),
('Ensembles', 'Ensembles pour femmes'),
('Hijabs', 'Différents modèles de hijabs'),
('Tuniques', 'Tuniques et vêtements longs'),
('Accessoires', 'Accessoires de mode');



INSERT INTO produit
(designation, quantite_stock, prix, photo, disponible,
 en_promo, prix_promo, code_categorie)
VALUES
('Robe longue', 15, 85.00, 'robe1.jpg', TRUE, FALSE, NULL, 1),
('Robe élégante', 10, 120.00, 'robe2.jpg', TRUE, TRUE, 100.00, 1),
('Ensemble classique', 12, 95.00, 'ensemble1.jpg', TRUE, FALSE, NULL, 2),
('Hijab jersey', 30, 20.00, 'hijab1.jpg', TRUE, FALSE, NULL, 3),
('Hijab mousseline', 25, 25.00, 'hijab2.jpg', TRUE, TRUE, 22.00, 3),
('Tunique longue', 8, 65.00, 'tunique1.jpg', TRUE, FALSE, NULL, 4),
('Sac élégant', 5, 75.00, 'sac1.jpg', TRUE, FALSE, NULL, 5);


INSERT INTO admin (email, password_hash)
VALUES ('admin@shop.tn', '$2y$10$1soj5LgndCoJXIge37RM2OaMRGhA15QFnZ1Wd97jYhS50Y1pmdsmC');


SELECT * FROM categorie;
SELECT * FROM produit;
SELECT * FROM admin;