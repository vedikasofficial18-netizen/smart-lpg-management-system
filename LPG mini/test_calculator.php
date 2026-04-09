<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LPG Cost Calculator Test</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            padding: 2rem;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
        }
        .test-container {
            max-width: 800px;
            margin: 0 auto;
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }
        .test-title {
            text-align: center;
            color: #4a9eff;
            margin-bottom: 2rem;
            font-size: 2rem;
        }
        .feature-list {
            list-style: none;
            padding: 0;
        }
        .feature-list li {
            background: rgba(74, 158, 255, 0.1);
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-radius: 10px;
            border-left: 3px solid #4a9eff;
        }
        .demo-section {
            background: rgba(255, 255, 255, 0.05);
            padding: 2rem;
            border-radius: 15px;
            margin-top: 2rem;
        }
        .demo-input {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .demo-input label {
            display: block;
            margin-bottom: 0.5rem;
            color: #b0b0b0;
        }
        .demo-input input {
            width: 100%;
            padding: 0.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #fff;
        }
        .demo-button {
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.1rem;
            margin-top: 1rem;
        }
        .result-box {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1 class="test-title">🧮 LPG Cost Calculator - Feature Demo</h1>
        
        <h2 style="color: #ffc107; margin-bottom: 1rem;">✅ New Features Added:</h2>
        <ul class="feature-list">
            <li>💰 <strong>Cost Calculation</strong> - Calculates daily and monthly LPG costs</li>
            <li>📊 <strong>Efficiency Score</strong> - Shows how efficiently you use LPG</li>
            <li>🎯 <strong>Smart Recommendations</strong> - Provides usage optimization tips</li>
            <li>💡 <strong>Cost Analysis</strong> - Alerts for high/low monthly costs</li>
            <li>📈 <strong>Dynamic Pricing</strong> - Customizable cylinder prices</li>
        </ul>
        
        <div class="demo-section">
            <h3 style="color: #4a9eff;">🧪 Try the Calculator:</h3>
            <div class="demo-input">
                <label>Family Members:</label>
                <input type="number" id="test_family_members" value="4" min="1" max="20">
            </div>
            <div class="demo-input">
                <label>Daily Usage per Person (kg):</label>
                <input type="number" id="test_daily_usage" value="0.50" step="0.01" min="0.1" max="5">
            </div>
            <div class="demo-input">
                <label>Cylinder Price (₹):</label>
                <input type="number" id="test_cylinder_price" value="850.00" step="0.01" min="0" max="2000">
            </div>
            <div class="demo-input">
                <label>Cylinder Capacity (kg):</label>
                <input type="number" id="test_cylinder_capacity" value="14.2" step="0.1" min="5" max="50">
            </div>
            <button class="demo-button" onclick="testCalculateLPGCost()">Calculate Cost & Usage</button>
        </div>
        
        <div class="result-box" id="testResult" style="display: none;">
            <h3 style="color: #4a9eff; margin-bottom: 1rem;">📊 Calculation Results:</h3>
            <p><strong>📅 Estimated Cylinder Duration:</strong> <span id="test_duration">0</span> days</p>
            <p><strong>⚖️ Total Daily Usage:</strong> <span id="test_usage">0</span> kg</p>
            <p><strong>💰 Cost per Day:</strong> ₹<span id="test_cost_day">0</span></p>
            <p><strong>📊 Cost per Month:</strong> ₹<span id="test_cost_month">0</span></p>
            <p><strong>🎯 Efficiency Score:</strong> <span id="test_efficiency">0</span>%</p>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="index.php" style="color: #4a9eff; text-decoration: none; font-size: 1.1rem;">
                🔙 Back to Login Page
            </a>
        </div>
    </div>
    
    <script>
        function testCalculateLPGCost() {
            const familyMembers = parseInt(document.getElementById('test_family_members').value);
            const dailyUsage = parseFloat(document.getElementById('test_daily_usage').value);
            const cylinderPrice = parseFloat(document.getElementById('test_cylinder_price').value);
            const cylinderCapacity = parseFloat(document.getElementById('test_cylinder_capacity').value);
            
            if (familyMembers && dailyUsage && cylinderPrice && cylinderCapacity) {
                const totalDailyUsage = familyMembers * dailyUsage;
                const estimatedDays = Math.floor(cylinderCapacity / totalDailyUsage);
                const costPerDay = (cylinderPrice / estimatedDays).toFixed(2);
                const costPerMonth = (costPerDay * 30).toFixed(2);
                
                // Calculate efficiency score
                const idealDailyUsage = cylinderCapacity / 30;
                const efficiencyScore = Math.min(100, Math.max(0, 
                    ((idealDailyUsage / totalDailyUsage) * 100).toFixed(1)
                ));
                
                // Display results
                document.getElementById('test_duration').textContent = estimatedDays;
                document.getElementById('test_usage').textContent = totalDailyUsage.toFixed(2);
                document.getElementById('test_cost_day').textContent = costPerDay;
                document.getElementById('test_cost_month').textContent = costPerMonth;
                document.getElementById('test_efficiency').textContent = efficiencyScore;
                
                // Show results
                document.getElementById('testResult').style.display = 'block';
                
                // Add efficiency indicator
                const resultBox = document.getElementById('testResult');
                resultBox.className = 'result-box';
                
                if (efficiencyScore >= 80) {
                    resultBox.style.borderLeft = '4px solid #28a745';
                } else if (efficiencyScore >= 50) {
                    resultBox.style.borderLeft = '4px solid #ffc107';
                } else {
                    resultBox.style.borderLeft = '4px solid #dc3545';
                }
            }
        }
    </script>
</body>
</html>
