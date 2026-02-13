<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate Search - Admin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        .certificate-details {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 4px;
            margin-top: 30px;
            border-left: 4px solid #667eea;
        }

        .certificate-details h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #666;
            font-weight: 500;
        }

        .detail-value {
            color: #333;
            font-weight: 600;
        }

        .error-message {
            color: #c33;
            font-size: 13px;
            margin-top: 5px;
        }

        .reset-btn {
            margin-top: 30px;
            background: #ddd;
            color: #666;
            padding: 10px;
            text-align: center;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .reset-btn:hover {
            background: #ccc;
        }
    </style>
    @endif
</head>

<body>
    <div class="container">
        <h1>🔐 Certificate Search</h1>
        <p class="subtitle">Admin Portal - Verify Certificate Details</p>

        @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('certificates.lookup') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="certificate_id">Certificate ID</label>
                <input
                    type="text"
                    id="certificate_id"
                    name="certificate_id"
                    placeholder="Enter certificate ID (e.g., P00221)"
                    value="{{ old('certificate_id') }}"
                    required>
                @error('certificate_id')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit">Search Certificate</button>
        </form>

        @if (isset($searched) && $searched)
        @if ($certificate)
        <div class="alert alert-success">
            ✓ Certificate Found - Valid Certificate
        </div>
        <div class="certificate-details">
            <h2>Certificate Details</h2>
            <div class="detail-row">
                <span class="detail-label">Certificate ID:</span>
                <span class="detail-value">{{ $certificate->certificate_id }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Owner Name:</span>
                <span class="detail-value">{{ $certificate->owner_name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Course:</span>
                <span class="detail-value">{{ $certificate->course }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Issued Date:</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($certificate->issued_at)->format('M d, Y') }}</span>
            </div>
        </div>
        @else
        <div class="alert alert-danger">
            ✗ Certificate Not Found - The inserted certificate ID is not valid
        </div>
        @endif
        <a href="{{ route('certificates.search') }}" style="display: block; margin-top: 20px; text-align: center; color: #667eea; text-decoration: none; font-weight: 500;">← Search Another Certificate</a>
        @endif
    </div>
</body>

</html>