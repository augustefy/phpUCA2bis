<?php

<?php
Class Artiste
{
    protected $id;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getNbAlbumsFaits(): int
    {
        return $this->nbAlbumsFaits;
    }

    public function setNbAlbumsFaits(int $nbAlbumsFaits): void
    {
        $this->nbAlbumsFaits = $nbAlbumsFaits;
    }
    protected $nom;
    protected $prenom;
    protected $nbAlbumsFaits;

    function __construct(int $i, string $n, string $p, int $nb)
    {
        $this->id = $i;
        $this->nom = $n;
        $this->prenom = $p;
        $this->nbAlbumsFaits = $nb;
    }

}