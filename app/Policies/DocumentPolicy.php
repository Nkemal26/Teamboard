<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Determine whether the user can view/download the document.
     */
    public function view(User $user, Document $document): bool
    {
        return $user->canViewContent($document->visibility, $document->department_id);
    }

    /**
     * Determine whether the user can delete the document.
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->isAdmin() || $document->user_id === $user->id;
    }
}