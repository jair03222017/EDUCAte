<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Materia;

class MateriaPolicy
{
    /**
     * Determine whether the user can update the materia.
     */
    public function update(User $user, Materia $materia): bool
    {
        // Permitir solo al docente propietario de la materia
        return $user->docente_id !== null && $user->docente_id === $materia->id_docente;
    }

    /**
     * Determine whether the user can delete the materia.
     */
    public function delete(User $user, Materia $materia): bool
    {
        return $this->update($user, $materia);
    }
}
