<?php
class News {
    protected string $url;
    protected string $nom;

    public function __construct(string $url, string $nom) {
        $this->url = $url;
        $this->nom = $nom;
    }

    public function get_url(): string {
        return $this->url;
    }

    public function get_nom(): string {
        return $this->nom;
    }
}
?>