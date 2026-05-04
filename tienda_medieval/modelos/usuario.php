<?php
class usuario{
    private $id;
    private $email;
    private $password;

    public function __construct($email, $password, $id=0){
        $this->id=$id;
        $this->email=$email;
        $this->password=$password;
    }

    /* Get  id */
    public function getid()
    { return $this->id;}

    /*Set id */
    public function setid($id): self
    {
        $this->id = $id;

        return $this;
    }

    /* Get the value of email */
    public function getemail()
    { return $this->email; }

    /**
     * Set the value of email
     */
    public function setemail($email): self
    { $this->email = $email;
    return $this;
    }

    /**
     * Get the value of password
     */
    public function getpassword()
    { return $this->password; }

    /**
     * Set the value of password
     */
    public function setpassword($password): self
    {
        $this->password = $password;
        return $this;
    }
}