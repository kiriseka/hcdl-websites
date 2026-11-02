<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function show(Member $member): View
    {
        abort_unless($member->is_visible, 404);

        return view('members.show', ['member' => $member->load('group')]);
    }
}
