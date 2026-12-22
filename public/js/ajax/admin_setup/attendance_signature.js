
// Delegated click event for dynamically loaded content
document.addEventListener('click', function (e) {
    if (e.target && (e.target.id === 'processBtn' || e.target.closest('#processBtn'))) {
        e.preventDefault();
        processAttendance();
    }
});

function processAttendance() {
    const attendanceDate = document.getElementById('attendance_date')?.value;
    const eventId = document.getElementById('event')?.value;
    const regNos = document.getElementById('reg_nos')?.value
    .replace(/\r?\n/g, ',')  // replace new lines with commas
    .trim();


    if (!attendanceDate || !eventId || !regNos) {
        alert('Please fill all fields');
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/admin/process-attendance-signature', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            attendance_date: attendanceDate,
            event_id: eventId,
            reg_nos: regNos
        })
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);  // popup
       
    })
    .catch(err => {
        console.error(err);
        alert('Something went wrong!');
    });
}
