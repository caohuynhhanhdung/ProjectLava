<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    // Quyền sửa project
    public function update(User $user, Project $project)
    {
        return $user->id === $project->user_id;
    }

    // Quyền xóa project
    public function delete(User $user, Project $project)
    {
        return $user->id === $project->user_id;
    }
}
