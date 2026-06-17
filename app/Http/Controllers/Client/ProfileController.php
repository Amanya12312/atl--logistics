<?php

namespace App\Http\Controllers\Client;


use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Profile\ProfileUpdateRequest;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('client.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

public function storeAddress(Request $request)
{
    $validated = $request->validate([
        'city_id' => 'required|exists:cities,id',
        'zone_id' => 'required|exists:city_zones,id',
        'address' => 'required|string|max:500',
        'is_default' => 'boolean'
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    // Создаем адрес, привязанный к пользователю
    $address = $user->addresses()->create($validated);

    return response()->json([
        'success' => true,
        'address' => $address,
        'message' => 'Адрес добавлен'
    ]);
}

/**
 * Обновление адреса.
 */
public function updateAddress(Request $request, UserAddress $address)
{
    abort_if($address->user_id !== Auth::id(), 403);

    $validated = $request->validate([
        'city_id' => 'required|exists:cities,id',
        'zone_id' => 'required|exists:city_zones,id',
        'address' => 'required|string|max:500',
        'is_default' => 'boolean'
    ]);

    $address->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Адрес обновлен'
    ]);
}

/**
 * Удаление адреса.
 */
public function destroyAddress(UserAddress $address)
{
    abort_if($address->user_id !== Auth::id(), 403);

    $address->delete();

    return response()->json([
        'success' => true,
        'message' => 'Адрес удален'
    ]);
}

}   