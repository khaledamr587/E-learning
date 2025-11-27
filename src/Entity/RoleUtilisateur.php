<?php

namespace App\Entity;

enum RoleUtilisateur: string
{
    case ADMINISTRATEUR = 'ROLE_ADMIN';
    case PROFESSEUR = 'ROLE_PROFESSEUR';
    case ETUDIANT = 'ROLE_ETUDIANT';
    case INVITE = 'ROLE_INVITE';
}

