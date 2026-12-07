<?php
class AdminModel extends Model
{
    // Cherche un admin par son e-mail. Renvoie un tableau, ou null si absent.
    public function findByEmail(string $email): ?array
    {
        // requête préparée : le "?" est remplacé de façon sécurisée
        // (protège contre l'injection SQL)
        $stmt = $this->db->prepare('SELECT * FROM admin WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        return $admin ?: null;   // fetch() renvoie false si rien trouvé
    }
}