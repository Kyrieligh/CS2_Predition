<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS2 Skin Price Predictor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #121212; /* Latar belakang gelap */
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
        }
        .card-header {
            background: linear-gradient(135deg, #d48220, #e69d45); /* Gradien Oranye khas CS2 */
            color: #fff;
            font-weight: 700;
            border-radius: 12px 12px 0 0 !important;
            border-bottom: none;
            padding: 20px;
        }
        .form-label {
            font-weight: 500;
            color: #b3b3b3;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }
        /* Styling untuk Input & Select agar menyatu dengan Dark Mode */
        .form-control, .form-select {
            background-color: #2b2b2b;
            border: 1px solid #444;
            color: #fff;
            border-radius: 6px;
        }
        .form-control:focus, .form-select:focus {
            background-color: #333;
            border-color: #d48220;
            box-shadow: 0 0 0 0.25rem rgba(212, 130, 32, 0.25);
            color: #fff;
        }
        /* Menghilangkan background putih pada opsi select di beberapa browser */
        option {
            background-color: #2b2b2b;
            color: #fff;
        }
        .btn-primary {
            background-color: #d48220;
            border-color: #d48220;
            font-weight: bold;
            padding: 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #b56c17;
            border-color: #b56c17;
            transform: translateY(-2px);
        }
        .price-result {
            background-color: #2d372b;
            color: #8ce971;
            border: 1px solid #416139;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="mb-0">CS2 Skin Price Predictor</h3>
                        <small class="text-white-50">Machine Learning Powered Estimation</small>
                    </div>
                    <div class="card-body p-4">
                        
                        @if(session('success'))
                            <div class="alert price-result fs-4 text-center shadow-sm">
                                <strong>{{ session('success') }}</strong>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('predict.price') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Weapon (Senjata)</label>
                                    <select name="Weapon" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Senjata --</option>
                                        <option value="AK-47">AK-47</option>
                                        <option value="M4A4">M4A4</option>
                                        <option value="M4A1-S">M4A1-S</option>
                                        <option value="AWP">AWP</option>
                                        <option value="Desert Eagle">Desert Eagle</option>
                                        <option value="Glock-18">Glock-18</option>
                                        <option value="USP-S">USP-S</option>
                                        <option value="MAC-10">MAC-10</option>
                                        <option value="MP9">MP9</option>
                                        <option value="SSG 08">SSG 08</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Skin</label>
                                    <select name="Name_Skins" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Skin --</option>
                                        <option value="Redline">Redline</option>
                                        <option value="Asiimov">Asiimov</option>
                                        <option value="Printstream">Printstream</option>
                                        <option value="Neo-Noir">Neo-Noir</option>
                                        <option value="Vulcan">Vulcan</option>
                                        <option value="Slate">Slate</option>
                                        <option value="Dragon Lore">Dragon Lore</option>
                                        <option value="Cyrex">Cyrex</option>
                                        <option value="Howl">Howl</option>
                                        <option value="Hyper Beast">Hyper Beast</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Rarity (Kelangkaan)</label>
                                    <select name="Rarity" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Rarity --</option>
                                        <option value="Consumer Grade">Consumer Grade</option>
                                        <option value="Industrial Grade">Industrial Grade</option>
                                        <option value="Mil-Spec Grade">Mil-Spec Grade</option>
                                        <option value="Restricted">Restricted</option>
                                        <option value="Classified">Classified</option>
                                        <option value="Covert">Covert</option>
                                        <option value="Contraband">Contraband</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Asal Case / Koleksi</label>
                                    <select name="Case" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Case --</option>
                                        <option value="Revolution Case">Revolution Case</option>
                                        <option value="Prisma 2 Case">Prisma 2 Case</option>
                                        <option value="Fracture Case">Fracture Case</option>
                                        <option value="Clutch Case">Clutch Case</option>
                                        <option value="Operation Phoenix Weapon Case">Operation Phoenix Weapon Case</option>
                                        <option value="CS:GO Weapon Case">CS:GO Weapon Case</option>
                                        <option value="Chroma 3 Case">Chroma 3 Case</option>
                                        <option value="Danger Zone Case">Danger Zone Case</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Min Wear (Batas Float Bawah)</label>
                                    <input type="number" step="0.01" min="0" max="1" name="Min_Wear" class="form-control" placeholder="Contoh: 0.10" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Max Wear (Batas Float Atas)</label>
                                    <input type="number" step="0.01" min="0" max="1" name="Max_Wear" class="form-control" placeholder="Contoh: 0.70" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Condition (Kondisi Skin)</label>
                                    <select name="Condition" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Kondisi --</option>
                                        <option value="Factory New">Factory New</option>
                                        <option value="Minimal Wear">Minimal Wear</option>
                                        <option value="Field-Tested">Field-Tested</option>
                                        <option value="Well-Worn">Well-Worn</option>
                                        <option value="Battle-Scarred">Battle-Scarred</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Apakah StatTrak?</label>
                                    <select name="Is_StatTrak" class="form-select" required>
                                        <option value="0">Tidak (Normal)</option>
                                        <option value="1">Ya (StatTrak)</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fs-5">PREDIKSI HARGA</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>