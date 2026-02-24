<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №13 - AJAX и Fetch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Лабораторная работа №13</h1>
        <h2>Основы AJAX и взаимодействие с сервером через fetch</h2>
        
        <div class="section">
            <h3>1. GET-запрос - Загрузка данных</h3>
            <button id="loadDataBtn" class="btn">Загрузить данные</button>
            <div id="dataContainer" class="data-container">
                <p class="hint">Нажмите кнопку для загрузки данных</p>
            </div>
        </div>

        <div class="section">
            <h3>2. POST-запрос - Добавление записи</h3>
            <form id="addUserForm">
                <div class="form-group">
                    <label for="name">Имя:</label>
                    <input type="text" id="name" name="name" required placeholder="Введите имя">
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="Введите email">
                </div>
                <button type="submit" class="btn">Добавить пользователя</button>
            </form>
            <div id="messageContainer" class="message-container"></div>
        </div>
    </div>

    <script>
        document.getElementById('loadDataBtn').addEventListener('click', function() {
            const dataContainer = document.getElementById('dataContainer');
            dataContainer.innerHTML = '<p class="loading">Загрузка данных...</p>';
            
            fetch('api.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Ошибка сети: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    dataContainer.innerHTML = '';
                    
                    if (data.length === 0) {
                        dataContainer.innerHTML = '<p class="hint">Нет данных для отображения</p>';
                        return;
                    }
                    
                    const table = document.createElement('table');
                    table.className = 'data-table';
                    
                    const thead = document.createElement('thead');
                    thead.innerHTML = `
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                        </tr>
                    `;
                    table.appendChild(thead);
                    
                    const tbody = document.createElement('tbody');
                    
                    data.forEach(item => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${item.id || '-'}</td>
                            <td>${item.name || '-'}</td>
                            <td>${item.email || '-'}</td>
                        `;
                        tbody.appendChild(row);
                    });
                    
                    table.appendChild(tbody);
                    dataContainer.appendChild(table);
                })
                .catch(error => {
                    dataContainer.innerHTML = `<p class="error">Ошибка: ${error.message}</p>`;
                    console.error('Ошибка GET-запроса:', error);
                });
        });

        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const messageContainer = document.getElementById('messageContainer');
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            
            const formData = {
                name: nameInput.value,
                email: emailInput.value
            };
            
            messageContainer.innerHTML = '<p class="loading">Отправка данных...</p>';
            
            fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Ошибка сети: ' + response.status);
                }
                return response.json();
            })
            .then(result => {
                if (result.status === 'success') {
                    messageContainer.innerHTML = `
                        <p class="success">
                            ✅ ${result.message}<br>
                            <small>Добавлен пользователь: ${result.user?.name || ''}</small>
                        </p>
                    `;
                    
                    nameInput.value = '';
                    emailInput.value = '';
                    
                    setTimeout(() => {
                        document.getElementById('loadDataBtn').click();
                    }, 500);
                } else {
                    messageContainer.innerHTML = `<p class="error">❌ ${result.message}</p>`;
                }
            })
            .catch(error => {
                messageContainer.innerHTML = `<p class="error">❌ Ошибка: ${error.message}</p>`;
                console.error('Ошибка POST-запроса:', error);
            });
        });
    </script>
</body>
</html>