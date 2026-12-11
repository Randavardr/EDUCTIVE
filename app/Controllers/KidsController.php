<?php

namespace App\Controllers;

use App\Libraries\EductiveContent;

/**
 * Serves the guest dashboard, chibi character customizer, and interactive play room
 * using static content without database or login requirements.
 */
class KidsController extends BaseController
{
    public function dashboard(): string
    {
        return view('kids/dashboard', [
            'pageTitle'    => 'EDUCTIVE — Media Edukasi & Permainan Anak',
            'activePage'   => 'dashboard',
            'activities'   => EductiveContent::activities(),
            'playTips'     => EductiveContent::playTips(),
            'avatarConfig' => EductiveContent::avatarCatalog()['defaults'],
        ]);
    }

    public function character(): string
    {
        $catalog = EductiveContent::avatarCatalog();

        return view('kids/avatar', [
            'pageTitle'     => 'Kustomisasi Karakter Chibi — EDUCTIVE',
            'activePage'    => 'character',
            'showBackHome'  => true,
            'defaults'      => $catalog['defaults'],
            'genderPresets' => $catalog['genderPresets'],
            'skinTones'     => $catalog['skinTones'],
            'hairColors'    => $catalog['hairColors'],
            'items'         => $catalog['items'],
        ]);
    }

    public function room(): string
    {
        return view('kids/room', [
            'pageTitle'    => 'Room Permainan — EDUCTIVE',
            'activePage'   => 'room',
            'showBackHome' => true,
            'activities'   => EductiveContent::activities(),
            'avatarConfig' => EductiveContent::avatarCatalog()['defaults'],
        ]);
    }
}
