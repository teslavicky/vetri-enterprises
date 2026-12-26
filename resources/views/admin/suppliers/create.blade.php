
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Supplier - Vetri Enterprises</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }
        .header {
            background: #172554;
            color: white;
            padding: 20px 30px;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }
        h2 { margin-top: 0; }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
        .field { margin-bottom: 5px; }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }
        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
        }
        textarea { min-height: 85px; resize: vertical; }
        .full { grid-column: 1 / -1; }
        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: 0;
            border-radius: 6px;
            color: white;
            background: #2563eb;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        .cancel { background: #64748b; }
        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
        .check { display: flex; align-items: center; gap: 8px; }
        .check input { width: auto; }
        .buttons { margin-top: 20px; display: flex; gap: 10px; }
        @media(max-width:600px) {
            .grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
            .container { padding: 12px; }
        }
    </style>
</head>
<body>

<div class="header">
    <h2>VETRI ENTERPRISES</h2>
    Supplier Management
</div>

<div class="container">
    <div class="card">
        <h2>Add New Supplier</h2>
        <p>Enter supplier details below.</p>

        @if($errors->any())
            <div style="color:#dc2626;margin-bottom:15px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.suppliers.store') }}">
            @csrf

            <div class="grid">

                <div class="field">
                    <label>Supplier Code *</label>
                    <input type="text" name="supplier_code"
                           value="{{ old('supplier_code') }}"
                           placeholder="Example: SUP-001" required>
                    @error('supplier_code')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Supplier Name *</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Supplier / Company Name" required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile"
                           value="{{ old('mobile') }}"
                           placeholder="Mobile Number">
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Email Address">
                </div>

                <div class="field">
                    <label>GSTIN</label>
                    <input type="text" name="gstin"
                           value="{{ old('gstin') }}"
                           maxlength="15"
                           placeholder="GST Number">
                </div>

                <div class="field">
                    <label>City</label>
                    <input type="text" name="city"
                           value="{{ old('city') }}"
                           placeholder="City">
                </div>

                <div class="field">
                    <label>State</label>
                    <input type="text" name="state"
                           value="{{ old('state') }}"
                           placeholder="State">
                </div>

                <div class="field">
                    <label>Pincode</label>
                    <input type="text" name="pincode"
                           value="{{ old('pincode') }}"
                           maxlength="10"
                           placeholder="Pincode">
                </div>

                <div class="field full">
                    <label>Address</label>
                    <textarea name="address"
                              placeholder="Full Supplier Address">{{ old('address') }}</textarea>
                </div>

                <div class="field full">
                    <label class="check">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', '1') ? 'checked' : '' }}>
                        Active Supplier
                    </label>
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn">Save Supplier</button>
                <a href="{{ route('admin.suppliers.index') }}" class="btn cancel">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
