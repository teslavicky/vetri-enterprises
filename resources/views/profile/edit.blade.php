
<x-app-layout>
    <div style="background:#f3f4f6; min-height:100vh; padding:35px 15px;">
        <div style="max-width:900px; margin:auto;">
            <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.08);">

                <h2 style="font-size:26px; font-weight:bold; color:#1f2937; margin-bottom:25px;">
                    Customer Profile
                </h2>

                @if (session('status') === 'profile-updated')
                    <div style="background:#dcfce7; border:2px solid #16a34a; color:#166534; padding:18px; border-radius:10px; margin-bottom:25px; font-weight:bold;">
                        &#10003; PROFILE UPDATED SUCCESSFULLY!
                    </div>
                @endif

                @if ($errors->any())
                    <div style="background:#fee2e2; border:1px solid #dc2626; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">
                        <strong>Please check the following:</strong>
                        <ul style="padding-left:20px; margin-top:8px; list-style:disc;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <h3 style="font-size:19px; font-weight:bold; color:#2563eb; margin-bottom:18px;">
                        Personal Information
                    </h3>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px;">
                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">Full Name</label>
                            <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">
                        </div>

                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">Email Address</label>
                            <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">
                        </div>

                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">Mobile Number</label>
                            <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">
                        </div>

                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">GSTIN Number</label>
                            <input
                                type="text"
                                name="gstin"
                                maxlength="15"
                                autocomplete="off"
                                value="{{ old('gstin', $user->gstin) }}"
                                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0,15)"
                                placeholder="Enter 15-character GSTIN"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px; text-transform:uppercase;">
                            <small style="color:#6b7280;">Letters automatically convert to CAPITAL.</small>
                        </div>
                    </div>

                    <h3 style="font-size:19px; font-weight:bold; color:#2563eb; margin-top:35px; margin-bottom:18px;">
                        Address Details
                    </h3>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px;">
                        <div style="grid-column:1/-1;">
                            <label style="display:block; font-weight:600; margin-bottom:7px;">Address</label>
                            <textarea name="address" rows="3"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">City</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">
                        </div>

                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">State</label>
                            <input type="text" name="state" value="{{ old('state', $user->state) }}"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">
                        </div>

                        <div>
                            <label style="display:block; font-weight:600; margin-bottom:7px;">Pincode</label>
                            <input type="text" name="pincode" maxlength="10" value="{{ old('pincode', $user->pincode) }}"
                                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:7px;">
                        </div>
                    </div>

                    <h3 style="font-size:19px; font-weight:bold; color:#2563eb; margin-top:35px; margin-bottom:18px;">
                        Customer Account Type
                    </h3>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:15px;">

                        <div style="border:2px solid {{ ($user->wholesale_status ?? 'retail') === 'retail' ? '#2563eb' : '#e5e7eb' }}; background:#eff6ff; padding:18px; border-radius:10px;">
                            <strong style="font-size:17px;">Retail Customer</strong>
                            <p style="font-size:13px; color:#4b5563; margin-top:8px;">
                                Regular retail shopping and retail pricing.
                            </p>
                            @if (($user->wholesale_status ?? 'retail') === 'retail')
                                <strong style="color:#2563eb;">CURRENT ACCOUNT</strong>
                            @endif
                        </div>

                        <div style="border:2px solid {{ ($user->wholesale_status ?? '') === 'approved' ? '#16a34a' : '#e5e7eb' }}; background:#f0fdf4; padding:18px; border-radius:10px;">
                            <strong style="font-size:17px;">Wholesale Customer</strong>
                            <p style="font-size:13px; color:#4b5563; margin-top:8px;">
                                Business customer pricing after GST verification and admin approval.
                            </p>
                            <strong style="color:#166534;">
                                {{ ucfirst(str_replace('_', ' ', $user->wholesale_status ?? 'retail')) }}
                            </strong>
                        </div>
                    </div>

                    <h3 style="font-size:19px; font-weight:bold; color:#2563eb; margin-top:30px; margin-bottom:18px;">
                        Verification Status
                    </h3>

                    <div style="background:#f9fafb; border:1px solid #e5e7eb; padding:20px; border-radius:9px;">
                        <p style="margin-bottom:12px;">
                            <strong>GST Verification:</strong>
                            {{ ucfirst(str_replace('_', ' ', $user->gst_status ?? 'not_submitted')) }}
                        </p>

                        <p style="font-size:13px; color:#6b7280;">
                            Submit your GSTIN to request wholesale access. Admin will review and approve your account.
                        </p>
                    </div>

                    <div style="margin-top:30px; padding-top:20px; border-top:1px solid #e5e7eb;">
                        <button type="submit"
                            style="background:#2563eb; color:white; padding:14px 35px; border:0; border-radius:8px; font-size:16px; font-weight:bold; cursor:pointer;">
                            SAVE PROFILE
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
