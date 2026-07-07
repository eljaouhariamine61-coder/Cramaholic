<style>
    .schedule-container {
        width: 100%;
        margin-top: 20px;
    }

    .schedule-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .schedule-table {
        width: 100%; /* Changed from 10% to 100% to fill the view */
        border-collapse: collapse;
        background-color: #ffffff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    .schedule-table thead {
        background-color: #2c3e50;
        color: white;
    }

    .schedule-table th, 
    .schedule-table td {
        border: 1px solid #eff2f5;
        padding: 15px;
        text-align: center;
        font-size: 14px;
    }

    .schedule-table tbody tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    .schedule-table tbody tr:hover {
        background-color: #f1faff;
    }
</style>


<div class="schedule-container">
    <h1 class="schedule-title">CS Schedule</h1>

    <table class="schedule-table">
        <thead>
            <tr>
                <th>Time</th>
                <th>Monday</th>
                <th>Tuesday</th>
                <th>Wednesday</th>
                <th>Thursday</th>
                <th>Friday</th>
            </tr>
        </thead>
        <tbody id="schedule-body">
            </tbody>
    </table>
</div>

<script>
    // Your existing JS logic remains exactly the same
    (function() {
        const subjects = ["Language", "Lunix", "Advanced Excel", "ADD", "ML", "PHP"];
        const times = ["08:30 - 10:00", "10:15 - 11:45", "12:00 - 13:30", "14:30 - 16:00", "16:15 - 17:45"];
        const tbody = document.getElementById("schedule-body");

        times.forEach(time => {
            const row = document.createElement("tr");
            const timeCell = document.createElement("td");
            timeCell.innerHTML = `<strong>${time}</strong>`;
            row.appendChild(timeCell);

            for (let i = 0; i < 5; i++) {
                const cell = document.createElement("td");
 // 30% chance to leave the cell blank
                // Adjust the 0.3 higher for more blanks, lower for fewer
                if (Math.random() > 0.4) {
                    cell.textContent = subjects[Math.floor(Math.random() * subjects.length)];
                } else {
                    cell.textContent = ""; // Leave blank
                }
            row.appendChild(cell);
            }
            tbody.appendChild(row);
        });
    })();
</script>