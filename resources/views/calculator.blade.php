@extends('FrontEnd.layout.headfoot')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-cover bg-center bg-no-repeat">
    <div class="cards-wrapper">
        <div class="card mobile-card">
            <div class="card-header">
                <div class="status-indicator"></div>
                <h1 class="text-2xl font-bold text-white">Kalkulator</h1>
            </div>
            
            <div class="card-content">
                <!-- Display -->
                <div class="mb-6">
                    <div class="bg-white rounded-lg p-4 text-right">
                        <div id="display" class="text-3xl font-mono text-gray-800 min-h-[48px] flex items-center justify-end">0</div>
                    </div>
                </div>

                <!-- Error Message -->
                <div id="errorMessage" class="hidden mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <span id="errorText"></span>
                </div>

                <!-- Number Input Fields -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-white-700 mb-2">Angka Pertama</label>
                        <input type="text" id="num1" class="w-full px-4 py-2 bg-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg" placeholder="Masukkan angka">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white-700 mb-2">Angka Kedua</label>
                        <input type="text" id="num2" class="w-full px-4 py-2 bg-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg" placeholder="Masukkan angka">
                    </div>
                </div>

              <!-- Operation Buttons -->
<div class="grid grid-cols-4 gap-3 mb-6">
    <button onclick="setOperation('+')"
        class="operation-btn bg-transparent border-2 border-white text-white font-bold py-3 rounded-lg
               transition duration-200 transform hover:scale-105 hover:bg-white/10">
        +
    </button>

    <button onclick="setOperation('-')"
        class="operation-btn bg-transparent border-2 border-white text-white font-bold py-3 rounded-lg
               transition duration-200 transform hover:scale-105 hover:bg-white/10">
        −
    </button>

    <button onclick="setOperation('*')"
        class="operation-btn bg-transparent border-2 border-white text-white font-bold py-3 rounded-lg
               transition duration-200 transform hover:scale-105 hover:bg-white/10">
        ×
    </button>

    <button onclick="setOperation('/')"
        class="operation-btn bg-transparent border-2 border-white text-white font-bold py-3 rounded-lg
               transition duration-200 transform hover:scale-105 hover:bg-white/10">
        ÷
    </button>
</div>


                <!-- Action Buttons -->
               <!-- Action Button -->
<div class="mb-6">
    <button onclick="clearAll()"
        class="w-full bg-[#FFFFFF] hover:bg-[#FFFFFF] text-purple-400 font-bold py-3 rounded-lg
               transition duration-200 transform hover:scale-105">
        Hapus
    </button>
</div>

                <!-- Current Operation Display -->
                <div class="text-center">
                    <span id="currentOperation" class="text-lg text-white"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentOperation = null;
        let history = [];

        function setOperation(op) {
            currentOperation = op;
            updateOperationDisplay();
            clearError();
            autoCalculate(); // Trigger calculation when operation is selected
        }

        function updateOperationDisplay() {
            const display = document.getElementById('currentOperation');
            if (currentOperation) {
                const opSymbols = {
                    '+': '+',
                    '-': '−',
                    '*': '×',
                    '/': '÷'
                };
                display.textContent = `Operasi: ${opSymbols[currentOperation]}`;
            } else {
                display.textContent = '';
            }
        }

        function validateInputs() {
            const num1 = document.getElementById('num1').value.trim();
            const num2 = document.getElementById('num2').value.trim();

            if (!num1 || !num2) {
                showError('Field tidak boleh kosong!');
                return false;
            }

            // Support both dot and comma for decimal
            const parsedNum1 = parseFloat(num1.replace(',', '.'));
            const parsedNum2 = parseFloat(num2.replace(',', '.'));

            if (isNaN(parsedNum1) || isNaN(parsedNum2)) {
                showError('Nomor tidak valid!');
                return false;
            }

            if (currentOperation === '/' && parsedNum2 === 0) {
                showError('Tidak bisa membagi dengan nol!');
                return false;
            }

            return { valid: true, num1: parsedNum1, num2: parsedNum2 };
        }

        function calculate() {
            clearError();

            if (!currentOperation) {
                showError('Pilih operasi terlebih dahulu!');
                return;
            }

            const validation = validateInputs();
            if (!validation.valid) {
                return;
            }

            const num1 = validation.num1;
            const num2 = validation.num2;
            let result;

            switch (currentOperation) {
                case '+':
                    result = num1 + num2;
                    break;
                case '-':
                    result = num1 - num2;
                    break;
                case '*':
                    result = num1 * num2;
                    break;
                case '/':
                    result = num1 / num2;
                    break;
            }

            // Format result to show decimal places when needed
            let formattedResult;
            if (Number.isInteger(result)) {
                formattedResult = result.toString();
            } else {
                formattedResult = result.toFixed(4).replace(/\.?0+$/, '');
            }

            // Update display
            document.getElementById('display').textContent = formattedResult;

            // Add to history
            addToHistory(num1, num2, currentOperation, result);

            // Clear inputs for next calculation
            document.getElementById('num1').value = '';
            document.getElementById('num2').value = '';
            currentOperation = null;
            updateOperationDisplay();
        }

        function addToHistory(num1, num2, operation, result) {
            const opSymbols = {
                '+': '+',
                '-': '−',
                '*': '×',
                '/': '÷'
            };

            // Format numbers for display
            const formatNum = (num) => {
                if (Number.isInteger(num)) {
                    return num.toString();
                } else {
                    return num.toFixed(4).replace(/\.?0+$/, '');
                }
            };

            const calculation = `${formatNum(num1)} ${opSymbols[operation]} ${formatNum(num2)} = ${formatNum(result)}`;
            history.unshift({
                calculation: calculation,
                timestamp: new Date().toLocaleTimeString('id-ID')
            });

            updateHistoryDisplay();
        }

        function updateHistoryDisplay() {
            const historyDiv = document.getElementById('history');
            
            if (history.length === 0) {
                historyDiv.innerHTML = '<p class="text-gray-500 text-center">Belum ada riwayat perhitungan</p>';
                return;
            }

            historyDiv.innerHTML = history.map((item, index) => `
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                    <div class="font-mono text-sm">${item.calculation}</div>
                    <div class="text-xs text-gray-500 mt-1">${item.timestamp}</div>
                </div>
            `).join('');
        }

        function clearAll() {
            document.getElementById('num1').value = '';
            document.getElementById('num2').value = '';
            document.getElementById('display').textContent = '0';
            currentOperation = null;
            updateOperationDisplay();
            clearError();
        }

        function clearHistory() {
            history = [];
            updateHistoryDisplay();
        }

        function showError(message) {
            const errorDiv = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            errorText.textContent = message;
            errorDiv.classList.remove('hidden');
        }

        function clearError() {
            document.getElementById('errorMessage').classList.add('hidden');
        }

        // Add keyboard support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                calculate();
            } else if (e.key === 'Escape') {
                clearAll();
            } else if (e.key === '+' || e.key === '-' || e.key === '*' || e.key === '/') {
                setOperation(e.key);
            }
        });

        // Add automatic calculation on input
        function autoCalculate() {
            clearError();

            const num1Input = document.getElementById('num1').value.trim();
            const num2Input = document.getElementById('num2').value.trim();

            // Show first number in display if only first number is entered
            if (num1Input && !num2Input && !currentOperation) {
                const parsedNum1 = parseFloat(num1Input.replace(',', '.'));
                if (!isNaN(parsedNum1)) {
                    let formattedResult = Number.isInteger(parsedNum1) ? parsedNum1.toString() : parsedNum1.toFixed(4).replace(/\.?0+$/, '');
                    document.getElementById('display').textContent = formattedResult;
                }
                return;
            }

            if (!currentOperation) {
                return;
            }

            const validation = validateInputs();
            if (!validation.valid) {
                return;
            }

            const num1 = validation.num1;
            const num2 = validation.num2;
            let result;

            switch (currentOperation) {
                case '+':
                    result = num1 + num2;
                    break;
                case '-':
                    result = num1 - num2;
                    break;
                case '*':
                    result = num1 * num2;
                    break;
                case '/':
                    result = num1 / num2;
                    break;
            }

            // Format result to show decimal places when needed
            let formattedResult;
            if (Number.isInteger(result)) {
                formattedResult = result.toString();
            } else {
                formattedResult = result.toFixed(4).replace(/\.?0+$/, '');
            }

            // Update display
            document.getElementById('display').textContent = formattedResult;
        }

        // Update setOperation to also trigger calculation
        function setOperation(op) {
            currentOperation = op;
            updateOperationDisplay();
            clearError();
            autoCalculate(); // Trigger calculation when operation is selected
        }

        // Add input validation and auto calculation on typing
        document.getElementById('num1').addEventListener('input', function() {
            clearError();
            autoCalculate();
        });
        document.getElementById('num2').addEventListener('input', function() {
            clearError();
            autoCalculate();
        });
    </script>
</body>

<style>

.cards-wrapper {
  display: flex;
  gap: 40px;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
  min-height: 100vh;
}

.card {
  border-radius: 25px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
  transition: transform .3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

/* MOBILE CARD */
.mobile-card {
  width: 450px;
  height: 550px;
  position: relative;
  background: rgba(102, 135, 255, 0.61); /* Transparent blue */
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.image-container {
  height: 100%;
}

.background-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.text-overlay {
  position: absolute;
  top: 30px;
  left: 25px;
  right: 25px;
  color: white;
}

.main-title {
  font-size: 36px;
  font-weight: 700;
}

.subtitle {
  font-size: 26px;
  font-style: italic;
}

.description {
  font-size: 15px;
}

.generate-btn {
  position: absolute;
  bottom: 30px;
  left: 25px;
  right: 25px;
  padding: 16px;
  border-radius: 25px;
  border: none;
  background: linear-gradient(135deg,#6F8EEB,#77B6DF);
  color: white;
  font-weight: 600;
}

.card-header {
  padding: 15px 25px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.card-content {
  padding: 25px;
}

.stats-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.stat-item {
  padding: 20px;
  border-radius: 15px;
  background: #f4f6fb;
  text-align: center;
}

.stat-value {
  font-size: 28px;
}

.view-details-btn {
  width: 100%;
  margin-top: 25px;
  padding: 15px;
  border-radius: 25px;
  border: none;
  background: #758cf3ff;
  color: white;
  font-weight: 600;
}
</style>


</html>
@endsection
