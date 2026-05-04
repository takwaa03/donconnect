<?php
namespace App\Policies;
use App\Models\Don;
use App\Models\User;
class DonPolicy {
    public function update(User $user, Don $don): bool { return $user->id === $don->user_id; }
    public function delete(User $user, Don $don): bool { return $user->id === $don->user_id; }
}
