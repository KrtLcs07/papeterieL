<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Produit;
use flight\database\SimplePdo;
use flight\Engine;
use App\Utils\ValidationProduit;

class ProduitController
{
    /** @var Engine<object> */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

public function index(): void
{
    $colonnes = [
        'id' => 'p.id',
        'nom' => 'p.nom',
        'categorie' => 'c.nom',
        'prix' => 'p.prix',
        'stock' => 'p.stock',
    ];

    $tri = (string) ($this->app->request()->query->tri ?? 'id');
    if (!isset($colonnes[$tri])) {
        $tri = 'id';
    }
    $ordre = strtolower((string) ($this->app->request()->query->ordre ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
    $q = trim((string) ($this->app->request()->query->q ?? ''));

        $where = 'p.date_suppression IS NULL';
        $params = [];
    if ($q !== '') {
        $where .= ' AND (p.nom LIKE ? OR c.nom LIKE ?)';
        $params = ['%' . $q . '%', '%' . $q . '%'];
    }
        $categorie = (int) ($this->app->request()->query->categorie ?? 0);
    if ($categorie > 0) {
        $where .= ' AND p.id_categorie = ?';
        $params[] = $categorie;
    }
    if (($this->app->request()->query->stock_bas ?? '') === '1') {
        $where .= ' AND p.stock <= 5';
    }

    $categories = $this->db->fetchAll('SELECT id, nom FROM categories ORDER BY nom');
$produits = $this->db->fetchAll(
    'SELECT p.id, p.nom, p.prix, p.stock, c.nom AS categorie
        FROM produits p
        JOIN categories c ON c.id = p.id_categorie
        WHERE ' . $where . '
        ORDER BY ' . $colonnes[$tri] . ' ' . $ordre,
    $params
);

    $this->app->render('produits/index', [
        'produits' => $produits,
        'tri' => $tri,
        'ordre' => strtolower($ordre),
        'q' => $q,
        'categories' => $categories,
        'categorie' => $categorie,
        'succes' => $this->app->request()->query->succes ?? '',
        'erreur' => (string) ($this->app->request()->query->erreur ?? ''),
    ]);
}
public function detail(string $id): void
{
    $produit = $this->db->fetchRow(
        'SELECT p.id, p.nom, p.description, p.prix, p.stock, c.nom AS categorie
            FROM produits p
            JOIN categories c ON c.id = p.id_categorie
            WHERE p.id = ? AND p.date_suppression IS NULL',
        [(int) $id]
    );

    if ($produit === null) {
        $this->app->halt(404, 'Produit introuvable');
        return;
    }

    $this->app->render('produits/detail', [
        'produit' => $produit->getData(),
        'user' => \App\Security\AccessControl::currentUser(),
        'erreur' => (string) ($this->app->request()->query->erreur ?? ''),
        'succes' => (string) ($this->app->request()->query->succes ?? ''),
    ]);
}
public function creer(): void
{
    $this->afficherFormulaire('Nouveau produit', 'produits', [
        'nom' => '', 'description' => '', 'prix' => '', 'stock' => '0', 'id_categorie' => '',
    ], []);
}

public function enregistrer(): void
{
    $r = $this->app->request()->data;
    $donnees = [
        'nom' => trim((string) ($r->nom ?? '')),
        'description' => trim((string) ($r->description ?? '')),
        'prix' => str_replace(',', '.', trim((string) ($r->prix ?? ''))),
        'stock' => trim((string) ($r->stock ?? '')),
        'id_categorie' => trim((string) ($r->id_categorie ?? '')),
    ];

    $erreurs = ValidationProduit::valider($donnees, $this->idsCategories());
    if ($erreurs !== []) {
        $this->afficherFormulaire('Nouveau produit', 'produits', $donnees, $erreurs);
        return;
    }

    $produit = new Produit($this->db);
    $produit->nom = $donnees['nom'];
    $produit->description = $donnees['description'] !== '' ? $donnees['description'] : null;
    $produit->prix = (float) $donnees['prix'];
    $produit->stock = (int) $donnees['stock'];
    $produit->id_categorie = (int) $donnees['id_categorie'];
    $produit->insert();

    $this->app->redirect('/produits?succes=ajoute');
}
/**
 * @param array<string,string> $donnees
 * @param array<string,string> $erreurs
 */
private function afficherFormulaire(string $titre, string $action, array $donnees, array $erreurs): void
{
    $this->app->render('produits/formulaire', [
        'titre' => $titre,
        'action' => $action,
        'produit' => $donnees,
        'erreurs' => $erreurs,
        'categories' => $this->db->fetchAll('SELECT id, nom FROM categories ORDER BY nom'),
    ]);
}

/**
 * @return array<int,int>
 */
private function idsCategories(): array
{
    return array_map(function ($c) {
        return (int) $c['id'];
    }, $this->db->fetchAll('SELECT id FROM categories'));
}
public function modifier(string $id): void
{
    $produit = $this->trouver($id);
    if ($produit === null) {
        $this->app->halt(404, 'Produit introuvable');
        return;
    }

    $d = $produit->toArray();
    $donnees = [
        'nom' => (string) ($d['nom'] ?? ''),
        'description' => (string) ($d['description'] ?? ''),
        'prix' => (string) ($d['prix'] ?? ''),
        'stock' => (string) ($d['stock'] ?? ''),
        'id_categorie' => (string) ($d['id_categorie'] ?? ''),
    ];

    $this->afficherFormulaire('Modifier le produit', 'produits/' . (int) $id, $donnees, []);
}

public function mettreAJour(string $id): void
{
    $produit = $this->trouver($id);
    if ($produit === null) {
        $this->app->halt(404, 'Produit introuvable');
        return;
    }

    $r = $this->app->request()->data;
    $donnees = [
        'nom' => trim((string) ($r->nom ?? '')),
        'description' => trim((string) ($r->description ?? '')),
        'prix' => str_replace(',', '.', trim((string) ($r->prix ?? ''))),
        'stock' => trim((string) ($r->stock ?? '')),
        'id_categorie' => trim((string) ($r->id_categorie ?? '')),
    ];

    $erreurs = ValidationProduit::valider($donnees, $this->idsCategories());
    if ($erreurs !== []) {
        $this->afficherFormulaire('Modifier le produit', 'produits/' . (int) $id, $donnees, $erreurs);
        return;
    }

    $produit->nom = $donnees['nom'];
    $produit->description = $donnees['description'] !== '' ? $donnees['description'] : null;
    $produit->prix = (float) $donnees['prix'];
    $produit->stock = (int) $donnees['stock'];
    $produit->id_categorie = (int) $donnees['id_categorie'];
    $produit->save();

    $this->app->redirect('/produits/' . (int) $id . '?succes=modifie');
}

public function confirmerSuppression(string $id): void
{
    $produit = $this->trouver($id);
    if ($produit === null) {
        $this->app->halt(404, 'Produit introuvable');
        return;
    }
    $this->app->render('produits/suppression', ['produit' => $produit->toArray()]);
}

public function supprimer(string $id): void
{
    $produit = $this->trouver($id);
    if ($produit === null) {
        $this->app->halt(404, 'Produit introuvable');
        return;
    }
    $produit->date_suppression = date('Y-m-d H:i:s');
    $produit->save();
    (new \App\Utils\Journal($this->db))->ajouter('suppression_logique', 'Produit n°' . (int) $id, (int) ($_SESSION['user']['id'] ?? 0));
    $this->app->redirect('/produits?succes=supprime');
}

public function supprimerDefinitivement(string $id): void
{
    $produit = $this->db->fetchRow('SELECT id FROM produits WHERE id = ?', [(int) $id]);
    if ($produit === null) {
        $this->app->halt(404, 'Produit introuvable');
        return;
    }

    $liees = $this->db->fetchRow(
        'SELECT COUNT(*) AS n FROM lignes_commande WHERE id_produit = ?',
        [(int) $id]
    );
    if ($liees !== null && (int) $liees['n'] > 0) {
        $this->app->redirect('/produits/' . (int) $id . '?erreur=lie');
        return;
    }

    $this->db->runQuery('DELETE FROM produits WHERE id = ?', [(int) $id]);
    (new \App\Utils\Journal($this->db))->ajouter('suppression_definitive', 'Produit n°' . (int) $id, (int) ($_SESSION['user']['id'] ?? 0));
    $this->app->redirect('/produits?succes=definitif');
}

private function trouver(string $id): ?Produit
{
    $produit = new Produit($this->db);
    $produit->find((int) $id);

    if (!$produit->isHydrated() || $produit->date_suppression !== null) {
        return null;
    }

    return $produit;
}
}