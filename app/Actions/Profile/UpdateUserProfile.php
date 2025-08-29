<?php

namespace App\Actions\Profile;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateUserProfile
{
    public function handle(array $data, $user): void
    {
        \Log::info('Incoming profile update data', $data);
        if(isset($data['profile_picture']) && $data['profile_picture'] instanceof UploadedFile) {
            \Log::info('Profile picture value:', [
                'type' => gettype($data['profile_picture']),
                'class' => get_class($data['profile_picture'] ?? null),
            ]);
            if($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $data['profile_picture'] = $data['profile_picture']->store('profile_pictures', 'public');
        }

        $user->update($data);
    }
}
