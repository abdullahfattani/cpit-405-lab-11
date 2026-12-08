// Student: Abdullah Alfattani | Student ID: 2338121
document.querySelector('#load-totals').addEventListener('click', () => {
    const status = document.querySelector('#totals-status');
    const button = document.querySelector('#load-totals'); button.disabled = true;
    const request = new XMLHttpRequest(); request.open('GET', '../controllers/assessment-api.php'); request.responseType = 'json'; request.timeout = 15000;
    status.textContent = 'Requesting PHP JSON…';
    request.onload = () => {
        button.disabled = false;
        if (request.status !== 200 || !Array.isArray(request.response)) { status.textContent = 'The JSON request failed.'; return; }
        console.log('Lab 11 PHP JSON:', request.response);
        document.querySelector('#totals-output').textContent = JSON.stringify(request.response, null, 2);
        status.textContent = 'Loaded successfully. Open the browser console to see the array.';
    };
    request.onerror = request.ontimeout = () => { button.disabled = false; status.textContent = 'Network request failed. Try again.'; };
    request.send();
});
