<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController
{
    public function loginPage(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            // Sau khi đăng nhập, đưa khách về đúng mẫu vừa chọn.
            $productId = $request->integer('product');
            if ($productId > 0) {
                $request->session()->put('url.intended', route('products.show', $productId));
            }
            return view('account.login');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('account');
    }

    public function registerPage(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('account');
        }

        return view('account.register');
    }

    public function me(Request $request): array
    {
        return ['user' => $request->user()];
    }

    public function register(Request $request)
    {
        $profile = $this->profileFields($request);
        $data = $request->validate([
            'username' => 'required|string|min:3|max:50|regex:/^[a-zA-Z0-9_]+$/',
            'password' => 'required|string',
            'confirm_password' => 'required|same:password',
        ]);
        $this->checkPassword($data['password']);

        // Chỉ lưu các trường đã kiểm tra. Quyền mặc định của tài khoản mới là user.
        $profile['username'] = $data['username'];
        $profile['password'] = Hash::make($data['password']);

        try {
            User::create($profile);
        } catch (UniqueConstraintViolationException) {
            abort(409, 'Tên đăng nhập đã tồn tại.');
        }

        $message = 'Đăng ký thành công. Bạn có thể đăng nhập ngay.';

        if ($request->is('api/*')) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->route('login')->with('notice', $message);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $password = $credentials['password'];
        if (strlen($password) > 72 || str_contains($password, "\0")) {
            abort(401, 'Sai tên đăng nhập hoặc mật khẩu.');
        }

        // Laravel tìm tài khoản theo username và đối chiếu mật khẩu với bản băm trong users.
        if (!Auth::attempt($credentials)) {
            abort(401, 'Sai tên đăng nhập hoặc mật khẩu.');
        }

        // Laravel tạo lại mã phiên và giữ giỏ hàng hiện tại.
        $request->session()->forget(['last_order_id', 'last_order_quote']);
        $request->session()->regenerateToken();
        $user = $request->user();

        if ($request->is('api/*')) {
            return ['user' => $user];
        }

        // Nếu khách vào một trang cần đăng nhập, intended() đưa khách về trang đó.
        $destination = 'account';
        if ($user->role === 'admin') {
            $destination = 'admin.dashboard';
        }

        return redirect()->intended(route($destination));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = 'Đã đăng xuất.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('home')->with('notice', $message);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $profile = $this->profileFields($request);

        if (!$request->filled('new_password')) {
            $user->update($profile);
        } else {
            // Chỉ yêu cầu xác nhận mật khẩu cũ khi người dùng muốn đổi mật khẩu.
            $data = $request->validate([
                'new_password' => 'required|string',
                'current_password' => 'required|string',
                'confirm_password' => 'required|same:new_password',
            ]);
            $this->checkPassword($data['new_password']);

            $current = $data['current_password'];
            if (strlen($current) > 72 || str_contains($current, "\0")) {
                abort(400, 'Mật khẩu hiện tại không đúng.');
            }
            if (!Hash::check($current, $user->password)) {
                abort(400, 'Mật khẩu hiện tại không đúng.');
            }

            // Không ghi đè nếu một phiên khác đã đổi mật khẩu trong lúc xử lý.
            $profile['password'] = Hash::make($data['new_password']);
            $updated = User::whereKey($user->id)
                ->whereRaw('BINARY password = ?', [$user->password])
                ->update($profile);

            if (!$updated) {
                abort(409, 'Mật khẩu vừa thay đổi. Vui lòng thử lại.');
            }
        }

        if ($request->is('api/*')) {
            return ['user' => $user->refresh()];
        }

        return redirect()->route('account')->with('notice', 'Đã cập nhật tài khoản.');
    }

    private function profileFields(Request $request): array
    {
        return $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => ['nullable', 'regex:/^[+0-9 ()-]{7,20}$/'],
            'address' => 'nullable|string|max:1000',
        ], [], ['fullname' => 'họ tên', 'phone' => 'số điện thoại', 'address' => 'địa chỉ']);
    }

    private function checkPassword(string $password): void
    {
        // strlen đếm số byte, một ký tự tiếng Việt có thể chiếm nhiều byte.
        $bytes = strlen($password);
        if ($bytes < 8 || $bytes > 72 || str_contains($password, "\0")) {
            abort(400, 'Mật khẩu phải dài từ 8 đến 72 byte và không được chứa ký tự NUL.');
        }
    }
}
