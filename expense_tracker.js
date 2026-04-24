document.addEventListener('DOMContentLoaded', () => {
    const expenseForm   = document.getElementById('expenseForm');
    const chartCtx      = document.getElementById('expenseChart').getContext('2d');
    const expenseList   = document.getElementById('expenseList');
    const chartMode     = document.getElementById('chartMode');   // All / Daily / Monthly
    const chartPicker   = document.getElementById('chartPicker'); // dynamic date or month picker

    let expenseChart;
    let allExpenses = []; // cache all fetched expenses

    // ── Fetch ───────────────────────────────────────────────────────────────
    async function fetchExpenses() {
        try {
            const response = await fetch('get_expenses.php');
            // Read body ONCE as text to avoid "body stream already read" error
            const rawText = await response.text();
            let data;
            try {
                data = JSON.parse(rawText);
            } catch (e) {
                console.error('get_expenses.php non-JSON response:', rawText);
                expenseList.innerHTML = '<p style="color:red;">Could not load expenses.</p>';
                return;
            }

            if (data.success) {
                allExpenses = data.expenses;
                populatePicker();       // build the dynamic picker from real data
                applyFilterAndRender(); // render chart + table with current selection
            } else {
                expenseList.innerHTML = `<p style="color:red;">${data.message}</p>`;
            }
        } catch (err) {
            console.error('Network error:', err);
        }
    }

    // ── Populate the dynamic date/month picker from actual expense data ─────
    function populatePicker() {
        const mode = chartMode.value;

        if (mode === 'all') {
            // No picker needed for "All"
            chartPicker.style.display = 'none';
            return;
        }

        // Collect unique values depending on mode
        let uniqueValues;
        if (mode === 'daily') {
            // Unique dates: "YYYY-MM-DD"
            uniqueValues = [...new Set(allExpenses.map(e => e.date))].sort().reverse();
        } else {
            // Unique months: "YYYY-MM" derived from each expense date
            uniqueValues = [...new Set(allExpenses.map(e => e.date.slice(0, 7)))].sort().reverse();
        }

        // Build <option> elements with human-readable labels
        chartPicker.innerHTML = uniqueValues.map(val => {
            const label = mode === 'daily' ? formatDate(val) : formatMonth(val);
            return `<option value="${val}">${label}</option>`;
        }).join('');

        chartPicker.style.display = uniqueValues.length ? 'inline-block' : 'none';
    }

    // ── Format helpers ──────────────────────────────────────────────────────
    // "2025-03-15" → "15 Mar 2025"
    function formatDate(dateStr) {
        const d = new Date(dateStr + 'T00:00:00');
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    // "2025-03" → "March 2025"
    function formatMonth(monthStr) {
        const d = new Date(monthStr + '-01T00:00:00');
        return d.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
    }

    // ── Filter expenses based on current mode + picker selection ───────────
    function getFilteredExpenses() {
        const mode = chartMode.value;

        if (mode === 'daily') {
            // Show only expenses matching the selected date exactly
            const selectedDate = chartPicker.value;
            return allExpenses.filter(e => e.date === selectedDate);
        }

        if (mode === 'monthly') {
            // Show only expenses whose date starts with the selected "YYYY-MM"
            const selectedMonth = chartPicker.value;
            return allExpenses.filter(e => e.date.startsWith(selectedMonth));
        }

        // 'all' — return everything
        return allExpenses;
    }

    // ── Build chart title based on current selection ────────────────────────
    function getChartTitle() {
        const mode = chartMode.value;
        if (mode === 'daily')   return `Expenses on ${formatDate(chartPicker.value)}`;
        if (mode === 'monthly') return `Expenses for ${formatMonth(chartPicker.value)}`;
        return 'All Expenses by Category';
    }

    // ── Render pie chart ────────────────────────────────────────────────────
    function renderChart(subset) {
        // Aggregate total amount per category from the filtered subset
        const categories = [...new Set(subset.map(e => e.category))];
        const amounts    = categories.map(cat =>
            subset.filter(e => e.category === cat)
                  .reduce((sum, e) => sum + parseFloat(e.amount), 0)
        );

        if (expenseChart) expenseChart.destroy();

        expenseChart = new Chart(chartCtx, {
            type: 'pie',
            data: {
                labels:   categories.length ? categories : ['No Data'],
                datasets: [{
                    data: amounts.length ? amounts : [1],
                    backgroundColor: [
                        '#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40',
                        '#8A2BE2','#DEB887','#5F9EA0','#D2691E','#CD5C5C','#A0522D'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title:  { display: true, text: getChartTitle() }
                }
            }
        });
    }

    // ── Render expense table ────────────────────────────────────────────────
    function renderExpenseList(expenses) {
        if (!expenses.length) {
            expenseList.innerHTML = '<p>No expenses recorded yet.</p>';
            return;
        }
        let html = `<table>
            <thead><tr><th>Date</th><th>Item</th><th>Amount</th><th>Category</th></tr></thead>
            <tbody>`;
        expenses.forEach(e => {
            html += `<tr>
                <td>${e.date}</td>
                <td>${e.item_name}</td>
                <td>$${parseFloat(e.amount).toFixed(2)}</td>
                <td>${e.category}</td>
            </tr>`;
        });
        html += '</tbody></table>';
        expenseList.innerHTML = html;
    }

    // ── Central render trigger ──────────────────────────────────────────────
    function applyFilterAndRender() {
        const subset = getFilteredExpenses();
        renderChart(subset);
        renderExpenseList(allExpenses); // table always shows all expenses
    }

    // ── Event listeners ─────────────────────────────────────────────────────
    // When mode changes: rebuild picker options, then re-render
    chartMode.addEventListener('change', () => {
        populatePicker();
        applyFilterAndRender();
    });

    // When a specific date/month is picked: re-render chart only
    chartPicker.addEventListener('change', () => {
        applyFilterAndRender();
    });

    // ── Form submit ─────────────────────────────────────────────────────────
    expenseForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const response = await fetch('add_expense.php', {
                method: 'POST',
                body: new FormData(expenseForm)
            });
            // Read body ONCE to avoid "body stream already read"
            const rawText = await response.text();
            let result;
            try {
                result = JSON.parse(rawText);
            } catch (e) {
                console.error('add_expense.php non-JSON response:', rawText);
                alert('Server error — check console for details.');
                return;
            }

            if (result.success) {
                alert(result.message);
                expenseForm.reset();
                fetchExpenses(); // refresh data, picker, chart and table
            } else {
                alert('Error: ' + result.message);
            }
        } catch (err) {
            alert('Network error: ' + err.message);
        }
    });

    // Initial load
    fetchExpenses();
});
