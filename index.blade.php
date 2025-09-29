<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Electricity Billing System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh; /* full screen height */
            display: flex;
            justify-content: center; /* horizontal center */
            align-items: center;     /* vertical center */
            background: #f8f8f8;
        }
        .container {
            background: #fff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
        }
        .form-row {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            padding: 8px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 15px;
            background: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Electricity Bill Computation</h1>

        <form method="POST" action="{{ route('billing.compute') }}">
            @csrf
            <div class="form-row">
                <label>Customer Name:</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-row">
                <label>Customer Type:</label>
                <select name="type" required>
                    <option value="Lifeline">Lifeline (Low Income)</option>
                    <option value="Regular">Regular Household</option>
                    <option value="Commercial">Commercial</option>
                </select>
            </div>

            <div class="form-row">
                <label>Consumption (kWh):</label>
                <input type="number" name="consumption" required>
            </div>

            <button type="submit">Compute Bill</button>
        </form>
    </div>

    @if(isset($totalBill))
        <script>
            alert("Customer: {{ $name }}\n" +
                  "Type: {{ $type }}\n" +
                  "Consumption: {{ $consumption }} kWh\n" +
                  "Base Bill: ₱{{ number_format($baseBill,2) }}\n" +
                  "Total Bill: ₱{{ number_format($totalBill,2) }}");
        </script>
    @endif
</body>
</html>
