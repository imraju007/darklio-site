<?php
class Database
{
    private $conn;

    public function __construct()
    {
        if ( !$this->conn ) {
            //echo "<hr></hr>Connecting<hr>";
            //$this->conn = new mysqli("localhost", "darklio", "PoaeJtyWr1e3xt9di6B76nBtM", "darklio");
            $this->conn = new mysqli( "localhost", "root", "", "darklio" );
            if ( $this->conn->connect_error ) {
                die( "Connection failed: " . $this->conn->connect_error );
            }
            $this->conn->query( "SET time_zone='+0:00';" );
        }
    }

    public function getConn()
    {
        if ( $this->conn ) {
            return $this->conn;
        }
    }

    public function executeQuery( $sql )
    {
        $result = $this->conn->query( $sql );
        if ( $result->num_rows > 0 ) {
            while ( $row = $result->fetch_assoc() ) {
                $data[] = $row;
            }
            return $data;
        } else {
            return Null;
        }
    }


    public function insertQuery( $sql )
    {
        if ( $this->conn->query( $sql ) === True ) {
            return True;
        } else {
            return False;
        }
    }

    function __destruct()
    {
        //echo "<hr>Disconnecting<hr>";
        $this->conn->close();
    }
}