<?php
use Connection;
class TartisteGateway
{

    private Connection $conn; //

    /**
     * @param \Connection $conn
     */
    public function __construct()
    {
        $this->conn = new Connection('x','y','z',);

    }


    public function executeQuery(string $query, array $parameters = []) :bool {
        $this->stmt = parent::prepare($query);
        foreach ($parameters as $name => $value) {
            $this->stmt->bindValue($name, $value[0], $value[1]); }
        return $this->stmt->execute();
    }
    public function getResults(): array {
        return $this->stmt->fetchall();
    }

    public function insert(Artiste  $artiste)
    {
        $query = 'INSERT INTO Artiste VALUES(:id, :nom, :prenom, :nbAlbumsFaits)';

        $stmt = $this->conn->executeQuery($query, [
            ':id' => array($artiste->getId(), PDO::PARAM_STR),
            ':nom' => array($artiste->getNom(), PDO::PARAM_STR),
            ':prenom' => array($artiste->getPrenom(), PDO::PARAM_STR),
            ':nbAlbumsFaits' => array($artiste->getNbAlbumsFaits(), PDO::PARAM_INT)
        ]);
        return $stmt->rowCount();
    }

    public function nbAlbum(Artiste  $artiste){
        $query = 'SELECT nbALbumFait FROM Artist WHERE name = :name';

        $stmt = $this->conn->executeQuery ($query, [
            ':name' => array($artiste->getNom(), PDO::PARAM_STR)
        ]);
        return $stmt->getResults();
    }

    public function findByName(Artiste  $artiste)
    {
        $query = 'SELECT * FROM Artist WHERE name = :name';

        $stmt = $this->conn->executeQuery($query, [
            ':name' => array($artiste->getNom(), PDO::PARAM_STR)
        ]);
        return $stmt->getResults();
    }


}