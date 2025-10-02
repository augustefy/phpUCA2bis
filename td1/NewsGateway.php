<?php

class NewsGateway
{
    private Connection $con;

    public function __construct()
    {
        $this->con = new Connection('x','y','z',);
    }


    public function getNewsByPage(int $page, int $limit = 10): array
    {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT URL, nom 
                FROM TNews 
                ORDER BY nom ASC 
                LIMIT :limit OFFSET :offset";

        $stmt = $this->con->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countNews(): int //pour connaitre le nombre de news dans la base nous permet d'avoir le nombre de page de news
    {
        $sql = "SELECT COUNT(*) FROM TNews";
        $stmt = $this->con->query($sql);
        return (int)$stmt->fetchColumn();
    }
}