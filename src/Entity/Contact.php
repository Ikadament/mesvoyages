<?php

namespace App\Entity;

use Symfony\Component\Validator\Constrains as Assert;

class Contact {
    
    #[Assert\NoBlank()]
    #[Assert\Length(min:2, max:100)]
    private ?string $nom;
    
    #[Assert\NoBlank()]
    #[Assert\Email()]
    private ?string $email;
    
    #[Assert\NoBlank()]
    private ?string $message;
    
    #Pourquoi ici dans le cours ils ne sont pas en public?
    function getNom(): ?string {
        return $this->nom;
    }

    function getEmail(): ?string {
        return $this->email;
    }

    function getMessage(): ?string {
        return $this->message;
    }

    function setNom(?string $nom): self {
        $this->nom = $nom;
        return $this;
    }

    function setEmail(?string $email): self {
        $this->email = $email;
        return $this;
    }

    function setMessage(?string $message): self {
        $this->message = $message;
        return $this;
    }


}
