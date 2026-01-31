<!DOCTYPE html>
<html>
<head>
    <title>Client ID Print</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: Arial, sans-serif; }
        .page { display: flex; flex-direction: row; justify-content: space-between; width: 100%; }

        .id-card {
            width: 48%;
            border: 1px solid #000;
            padding: 10px;
            box-sizing: border-box;
        }

        .id-card h4 { text-align: center; margin-bottom: 10px; }
        .id-card img {
            width: 80%;
            height: auto;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
.id_space{
    margin-top:5px;
}
    </style>
</head>
<body>
    <div class="page">
        <!-- Front Side -->
        <div class="id-card">
            <!-- <h4>ID Front</h4> -->
            <img src="{{ public_path('storage/' . $client->client_nic_front_image) }}" alt="Front ID">
           
        </div>

        <div class="id_space">
        </div>

        <!-- Back Side -->
        <div class="id-card">
            <!-- <h4>ID Back</h4> -->
            <img src="{{ public_path('storage/' . $client->client_nic_back_image) }}" alt="Back ID">
            
        </div>
    </div>
</body>
</html>
