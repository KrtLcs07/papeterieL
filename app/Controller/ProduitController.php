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
    $produits = $this->db->fetchAll(
        'SELECT p.id, p.nom, p.prix, p.stock, c.nom AS categorie
         FROM produits p
         JOIN categories c ON c.id = p.id_categorie
         WHERE p.date_suppression IS NULL
         ORDER BY p.id DESC'
    );

    $this->app->render('produits/index', ['produits' => $produits]);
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

    $this->app->render('produits/detail', ['produit' => $produit->getData()]);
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

    $this->app->redirect('/produits');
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

    $this->app->redirect('/produits/' . (int) $id);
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