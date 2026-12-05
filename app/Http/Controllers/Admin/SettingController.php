<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        // Load all settings grouped by group or individually
        $settings = [
            'app_name' => Setting::get('app_name', 'Astology Premium'),
            'support_email' => Setting::get('support_email', 'ops@astologyapp.com'),
            'seo_meta_description' => Setting::get('seo_meta_description', 'Connect with India\'s top astrologers for personalized readings, daily horoscopes, and spiritual guidance.'),
            'favicon_path' => Setting::get('favicon_path'),
            'logo_path' => Setting::get('logo_path'),
            'social_preview_path' => Setting::get('social_preview_path'),
            
            // Commission
            'global_commission_percentage' => Setting::get('global_commission_percentage', 20.00),
            'global_package_commission_rate' => Setting::get('global_package_commission_rate', 50.00),
            'gift_admin_commission_percentage' => Setting::get('gift_admin_commission_percentage', 50.00),
            'ecommerce_commission_percentage' => Setting::get('ecommerce_commission_percentage', 15.00),
            'premium_yearly_commission_percentage' => Setting::get('premium_yearly_commission_percentage', 10.00),
            
            // Financial / Wallet & Tax Rules
            'min_wallet_recharge' => Setting::get('min_wallet_recharge', 100.00),
            'max_wallet_balance' => Setting::get('max_wallet_balance', 10000.00),
            'min_withdrawal_amount' => Setting::get('min_withdrawal_amount', 500.00),
            'min_withdrawal_gst_threshold' => Setting::get('min_withdrawal_gst_threshold', 0.00),
            'gst_enabled' => Setting::get('gst_enabled', true, 'boolean'),
            'gst_recharge_enabled' => Setting::get('gst_recharge_enabled', true, 'boolean'),
            'gst_withdrawal_enabled' => Setting::get('gst_withdrawal_enabled', true, 'boolean'),
            'gst_recharge_rate' => Setting::get('gst_recharge_rate', 18.00),
            'gst_withdrawal_rate' => Setting::get('gst_withdrawal_rate', 18.00),

            // Astrologer Payout TDS Management
            'tds_enabled' => Setting::get('tds_enabled', true, 'boolean'),
            'tds_rate' => Setting::get('tds_rate', 10.00),
            'tds_threshold' => Setting::get('tds_threshold', 0.00),

            // Company Tax / Billing Info
            'company_name' => Setting::get('company_name', 'Astology Premium Services Pvt Ltd'),
            'company_gstin' => Setting::get('company_gstin', '07AAAAA0000A1Z5'),
            'company_pan' => Setting::get('company_pan', 'AAAAA0000A'),
            'company_address' => Setting::get('company_address', 'Connaught Place, New Delhi, Delhi 110001'),
            'company_state' => Setting::get('company_state', 'Delhi'),
            'company_state_code' => Setting::get('company_state_code', '07'),
            
            'razorpay_key' => Setting::get('razorpay_key', ''),
            'razorpay_secret' => Setting::get('razorpay_secret') ? '••••••••••••••••' : '',
            'stripe_key' => Setting::get('stripe_key', ''),
            'stripe_secret' => Setting::get('stripe_secret') ? '••••••••••••••••' : '',
            'payment_gateway_mode' => Setting::get('payment_gateway_mode', 'sandbox'),
            'active_gateways' => Setting::get('active_gateways', ['razorpay']),

            // Astro Governance
            'default_chat_rate_per_minute' => Setting::get('default_chat_rate_per_minute', 15.00),
            'default_call_rate_per_minute' => Setting::get('default_call_rate_per_minute', 15.00),
            'default_video_call_rate_per_minute' => Setting::get('default_video_call_rate_per_minute', 15.00),
            'default_po_at_5_rate_per_minute' => Setting::get('default_po_at_5_rate_per_minute', 5.00),

            // Platform Guard / Security (Rate Limit)
            'rate_limit_enabled' => Setting::get('rate_limit_enabled', true, 'boolean'),
            'rate_limit_otp' => Setting::get('rate_limit_otp', 5),
            'rate_limit_auth' => Setting::get('rate_limit_auth', 60),
            'rate_limit_general' => Setting::get('rate_limit_general', 60),
            'rate_limit_tiered' => Setting::get('rate_limit_tiered', 30),
            'rate_limit_live_watch' => Setting::get('rate_limit_live_watch', 100),
            'rate_limit_api' => Setting::get('rate_limit_api', 120),

            // Chat Assistance
            'chat_assistance_enabled' => Setting::get('chat_assistance_enabled', true, 'boolean'),
            'chat_assistance_daily_limit' => Setting::get('chat_assistance_daily_limit', 5),

            // SMTP / Email Settings
            'smtp_host' => Setting::get('smtp_host', env('MAIL_HOST', '')),
            'smtp_port' => Setting::get('smtp_port', env('MAIL_PORT', '587')),
            'smtp_username' => Setting::get('smtp_username', env('MAIL_USERNAME', '')),
            'smtp_password' => Setting::get('smtp_password') ? '••••••••••••••••' : '',
            'smtp_encryption' => Setting::get('smtp_encryption', env('MAIL_SCHEME', 'tls')),
            'smtp_from_address' => Setting::get('smtp_from_address', env('MAIL_FROM_ADDRESS', '')),
            'smtp_from_name' => Setting::get('smtp_from_name', env('MAIL_FROM_NAME', config('app.name'))),
        ];

        // Fetch real admins for Team / RBAC management
        $operators = Admin::all();

        return view('admin.settings.index', compact('settings', 'operators'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // General
            'app_name' => 'nullable|string|max:255',
            'support_email' => 'nullable|email|max:255',
            'seo_meta_description' => 'nullable|string',
            'favicon' => 'nullable|image|mimes:ico,png,jpg,jpeg|max:1024',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
            'social_preview' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            
            // Commission
            'global_commission_percentage' => 'nullable|numeric|min:0|max:100',
            'global_package_commission_rate' => 'nullable|numeric|min:0|max:100',
            'gift_admin_commission_percentage' => 'nullable|numeric|min:0|max:100',
            'ecommerce_commission_percentage' => 'nullable|numeric|min:0|max:100',
            'premium_yearly_commission_percentage' => 'nullable|numeric|min:0|max:100',
            
            // Financial & GST Rules
            'min_wallet_recharge' => 'nullable|numeric|min:0',
            'max_wallet_balance' => 'nullable|numeric|min:0',
            'min_withdrawal_amount' => 'nullable|numeric|min:0',
            'min_withdrawal_gst_threshold' => 'nullable|numeric|min:0',
            'gst_enabled' => 'nullable|boolean',
            'gst_recharge_enabled' => 'nullable|boolean',
            'gst_withdrawal_enabled' => 'nullable|boolean',
            'gst_recharge_rate' => 'nullable|numeric|min:0|max:100',
            'gst_withdrawal_rate' => 'nullable|numeric|min:0|max:100',
            'tds_enabled' => 'nullable|boolean',
            'tds_rate' => 'nullable|numeric|min:0|max:100',
            'tds_threshold' => 'nullable|numeric|min:0',

            // Company Tax / Billing
            'company_name' => 'nullable|string|max:255',
            'company_gstin' => 'nullable|string|max:20',
            'company_pan' => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:500',
            'company_state' => 'nullable|string|max:100',
            'company_state_code' => 'nullable|string|max:10',
            
            // Payment Gateway
            'razorpay_key' => 'nullable|string',
            'razorpay_secret' => 'nullable|string',
            'stripe_key' => 'nullable|string',
            'stripe_secret' => 'nullable|string',
            'payment_gateway_mode' => 'nullable|in:sandbox,live',
            'active_gateways' => 'nullable|array',
            
            // Astro Governance
            'default_chat_rate_per_minute' => 'nullable|numeric|min:0',
            'default_call_rate_per_minute' => 'nullable|numeric|min:0',
            'default_video_call_rate_per_minute' => 'nullable|numeric|min:0',
            'default_po_at_5_rate_per_minute' => 'nullable|numeric|min:0',

            // Security
            'rate_limit_enabled' => 'nullable|boolean',
            'rate_limit_otp' => 'nullable|integer|min:0',
            'rate_limit_auth' => 'nullable|integer|min:0',
            'rate_limit_general' => 'nullable|integer|min:0',
            'rate_limit_tiered' => 'nullable|integer|min:0',
            'rate_limit_live_watch' => 'nullable|integer|min:0',
            'rate_limit_api' => 'nullable|integer|min:0',

            // Chat Assistance
            'chat_assistance_enabled' => 'nullable|boolean',
            'chat_assistance_daily_limit' => 'nullable|integer|min:0',

            // SMTP / Email
            'smtp_host' => 'nullable|string|max:255',
            'smtp_port' => 'nullable|integer|min:1|max:65535',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => 'nullable|string|max:255',
            'smtp_encryption' => 'nullable|in:tls,ssl,none',
            'smtp_from_address' => 'nullable|email|max:255',
            'smtp_from_name' => 'nullable|string|max:255',
        ]);

        // Save text settings
        $keys = [
            'app_name' => 'general',
            'support_email' => 'general',
            'seo_meta_description' => 'general',
            'global_commission_percentage' => 'commission',
            'global_package_commission_rate' => 'commission',
            'gift_admin_commission_percentage' => 'commission',
            'ecommerce_commission_percentage' => 'commission',
            'premium_yearly_commission_percentage' => 'commission',
            'min_wallet_recharge' => 'wallet',
            'max_wallet_balance' => 'wallet',
            'min_withdrawal_amount' => 'wallet',
            'min_withdrawal_gst_threshold' => 'wallet',
            'gst_enabled' => 'tax',
            'gst_recharge_enabled' => 'tax',
            'gst_withdrawal_enabled' => 'tax',
            'gst_recharge_rate' => 'tax',
            'gst_withdrawal_rate' => 'tax',
            'tds_enabled' => 'tax',
            'tds_rate' => 'tax',
            'tds_threshold' => 'tax',
            'company_name' => 'tax',
            'company_gstin' => 'tax',
            'company_pan' => 'tax',
            'company_address' => 'tax',
            'company_state' => 'tax',
            'company_state_code' => 'tax',
            'razorpay_key' => 'payment',
            'razorpay_secret' => 'payment',
            'stripe_key' => 'payment',
            'stripe_secret' => 'payment',
            'payment_gateway_mode' => 'payment',
            'default_chat_rate_per_minute' => 'astrologer_pricing',
            'default_call_rate_per_minute' => 'astrologer_pricing',
            'default_video_call_rate_per_minute' => 'astrologer_pricing',
            'default_po_at_5_rate_per_minute' => 'astrologer_pricing',
            'rate_limit_enabled' => 'rate_limit',
            'rate_limit_otp' => 'rate_limit',
            'rate_limit_auth' => 'rate_limit',
            'rate_limit_general' => 'rate_limit',
            'rate_limit_tiered' => 'rate_limit',
            'rate_limit_live_watch' => 'rate_limit',
            'rate_limit_api' => 'rate_limit',
            'chat_assistance_enabled' => 'chat_assistance',
            'chat_assistance_daily_limit' => 'chat_assistance',
            'smtp_host' => 'smtp',
            'smtp_port' => 'smtp',
            'smtp_username' => 'smtp',
            'smtp_password' => 'smtp',
            'smtp_encryption' => 'smtp',
            'smtp_from_address' => 'smtp',
            'smtp_from_name' => 'smtp',
        ];

        foreach ($keys as $key => $group) {
            if ($request->has($key)) {
                $value = $request->input($key);
                
                // Secure secrets by masking and encrypting
                if (str_ends_with($key, '_secret') || $key === 'smtp_password') {
                    if (empty($value) || $value === '••••••••••••••••') {
                        continue;
                    }
                    $value = \Illuminate\Support\Facades\Crypt::encryptString($value);
                }
                
                $type = 'string';
                if (str_contains($key, 'percentage') || str_contains($key, 'rate') || str_contains($key, 'amount') || str_contains($key, 'recharge') || str_contains($key, 'balance') || str_contains($key, 'threshold')) {
                    $type = 'decimal';
                } elseif (str_contains($key, 'limit_enabled') || str_contains($key, 'gst_enabled') || str_contains($key, '_enabled') || $key === 'chat_assistance_enabled') {
                    $type = 'boolean';
                    $value = $request->boolean($key);
                } elseif (str_contains($key, 'limit_') || $key === 'chat_assistance_daily_limit') {
                    $type = 'integer';
                }
                Setting::set($key, $value, $type, $group);
            }
        }

        // Save array settings
        if ($request->has('active_gateways')) {
            Setting::set('active_gateways', json_encode($request->input('active_gateways')), 'json', 'payment');
        } else {
            Setting::set('active_gateways', json_encode([]), 'json', 'payment');
        }

        // Handle File Uploads
        $fileFields = ['favicon' => 'favicon_path', 'logo' => 'logo_path', 'social_preview' => 'social_preview_path'];
        foreach ($fileFields as $field => $settingKey) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                
                // For favicon, save it directly as favicon.ico inside public folder if extension is ico
                if ($field === 'favicon' && $file->getClientOriginalExtension() === 'ico') {
                    $file->move(public_path(), 'favicon.ico');
                    Setting::set($settingKey, '/favicon.ico', 'string', 'general');
                } else {
                    $filename = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/settings'), $filename);
                    $path = '/uploads/settings/' . $filename;
                    Setting::set($settingKey, $path, 'string', 'general');
                }
            }
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }

    // Operator (RBAC) Management
    public function storeOperator(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,admin',
            'is_active' => 'required|boolean',
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => $request->role,
            'is_active' => $request->is_active,
        ]);

        return redirect()->back()->with('success', 'Operator created successfully.');
    }

    public function updateOperator(Request $request, $id)
    {
        $operator = Admin::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:super_admin,admin',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'is_active' => $request->is_active,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $operator->update($data);

        return redirect()->back()->with('success', 'Operator updated successfully.');
    }

    public function destroyOperator($id)
    {
        $operator = Admin::findOrFail($id);

        // Prevent self deletion
        if (Auth::guard('admin')->id() === $operator->id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting the last super admin
        if ($operator->role === 'super_admin' && Admin::where('role', 'super_admin')->count() <= 1) {
            return redirect()->back()->with('error', 'You cannot delete the last Super Admin.');
        }

        $operator->delete();

        return redirect()->back()->with('success', 'Operator deleted successfully.');
    }
}
