INSERT INTO "user" (email, nom, prenom, type_compte, password) 
VALUES ('test@test.com', 'Test', 'User', 'client', '$2y$13$60wkWC1ytbAY/9jLPgFJmeqds5TczEEeK2SMpc29Jn1rHyc3.rf0.')
ON CONFLICT (email) DO NOTHING;
