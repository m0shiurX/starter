<?php

declare(strict_types=1);

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use Domain\Platform\User\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role as Roles;

final class AdminController extends Controller
{
    public function index(): Response
    {
        $per_page = request()->input('per_page', 10);
        $results = User::with('roles')->where('type', 'regular')->paginate($per_page);
        $roles = Roles::all();

        return Inertia::render('platform/admin', [
            'results' => $results,
            'roles' => $roles,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('platform/admin');
    }
}
