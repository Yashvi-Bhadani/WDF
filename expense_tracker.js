document.addEventListener('DOMContentLoaded', () => {
    const expenseForm = document.getElementById('expenseForm');
    const expenseChartCtx = document.getElementById('expenseChart').getContext('2d');
    const expenseList = document.getElementById('expenseList');
    const todayTotalSpan = document.getElementById('todayTotal');

    let expenseChart;

    // Fetch and display existing expenses
    async function fetchExpenses() {
        try {
            const response = await fetch('get_expenses.php');
            const data = await response.json();
            
            if (data.success) {
                renderChart(data.expenses);
                renderExpenseList(data.expenses);
                calculateTodayTotal(data.expenses);
            } else {
                console.error('Failed to fetch expenses:', data.message);
            }
        } catch (error) {
            console.error('Error fetching expenses:', error);
        }
    }

    // Render the chart based on fetched data
    function renderChart(expenses) {
        const categories = [...new Set(expenses.map(exp => exp.category))];
        const amounts = categories.map(cat => 
            expenses.filter(exp => exp.category === cat)
                    .reduce((total, exp) => total + parseFloat(exp.amount), 0)
        );

        if (expenseChart) {
            expenseChart.destroy(); // Destroy existing chart to avoid duplicates
        }

        expenseChart = new Chart(expenseChartCtx, {
            type: 'pie',
            data: {
                labels: categories,
                datasets: [{
                    label: 'Expense by Category',
                    data: amounts,
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40',
                        '#8A2BE2', '#DEB887', '#5F9EA0', '#D2691E', '#CD5C5C', '#A0522D'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: {
                        display: true,
                        text: 'Your Expenses by Category'
                    }
                }
            }
        });
    }

    // Render the list of expenses in a table
    function renderExpenseList(expenses) {
        if (expenses.length === 0) {
            expenseList.innerHTML = '<p>No expenses recorded yet.</p>';
            return;
        }

        let tableHTML = `
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Item</th>
                        <th>Amount</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
        `;
        expenses.forEach(exp => {
            tableHTML += `
                <tr>
                    <td>${exp.date}</td>
                    <td>${exp.item_name}</td>
                    <td>$${parseFloat(exp.amount).toFixed(2)}</td>
                    <td>${exp.category}</td>
                </tr>
            `;
        });
        tableHTML += '</tbody></table>';
        expenseList.innerHTML = tableHTML;
    }
    
    // Calculate and display today's total expense
    function calculateTodayTotal(expenses) {
        const today = new Date().toISOString().split('T')[0];
        const todayExpenses = expenses.filter(exp => exp.date === today);
        const total = todayExpenses.reduce((sum, exp) => sum + parseFloat(exp.amount), 0);
        todayTotalSpan.textContent = `$${total.toFixed(2)}`;
    }

    // Handle form submission
    expenseForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(expenseForm);
        
        try {
            const response = await fetch('add_expense.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                alert(result.message);
                expenseForm.reset();
                fetchExpenses(); // Refresh data after adding new expense
            } else {
                alert(result.message);
            }
        } catch (error) {
            alert('Error submitting form: ' + error.message);
        }
    });

    // Initial data fetch
    fetchExpenses();
});