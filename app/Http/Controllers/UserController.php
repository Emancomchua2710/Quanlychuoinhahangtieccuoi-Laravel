<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
<<<<<<< HEAD
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng!'], 401);
        }


        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    // 📋 Danh sách user (có tìm kiếm + phân trang)
    public function index(Request $request)
    {
        $query = User::query();

        // Tìm kiếm theo username hoặc email
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->paginate(10);

        // Xử lý ảnh + đảm bảo phone, address luôn có dữ liệu
        $users->setCollection(
            $users->getCollection()->map(function ($user) {
                if ($user->image_url && !preg_match('/^https?:\/\//', $user->image_url)) {
                    $user->image_url = asset(trim($user->image_url, '/'));
                }
                $user->phone = $user->phone ?? '';
                $user->address = $user->address ?? '';
                return $user;
            })
        );

        return response()->json($users);
=======
    // Lấy danh sách user
    public function index()
    {
        return response()->json(User::all(), 200);
>>>>>>> hai/profileUser
    }

    // Thêm user
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,staff,customer',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password_hash' => Hash::make($request->password),
            'email' => $request->email,
            'role' => $request->role,
            'image_url' => $request->image_url,
        ]);

        return response()->json($user, 201);
    }

    // Sửa user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'username' => $request->username ?? $user->username,
            'email' => $request->email ?? $user->email,
            'role' => $request->role ?? $user->role,
            'image_url' => $request->image_url ?? $user->image_url,
        ]);

        return response()->json($user, 200);
    }

    // Xóa user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User deleted'], 200);
    }
}
