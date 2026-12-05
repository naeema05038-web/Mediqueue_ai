// public/js/queue.js

setInterval(function() {
    if (document.getElementById('queue-table-body')) {
        
    }
}, 10000);

async function callNext(tokenId) {
    if(!confirm("Call this patient to the room?")) return;
    
    let btn = document.getElementById('btn-call-' + tokenId);
    if(btn) {
        btn.disabled = true;
        btn.innerHTML = 'Calling...';
    }

    try {
        let res = await fetch('../api/queue.php?action=call_next', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `token_id=${tokenId}`
        });
        let data = await res.json();
        
        if(data.status === 'success') {
            window.location.reload(); 
        } else {
            alert("Error: " + data.message);
            if(btn) { btn.disabled = false; btn.innerHTML = 'Call Next'; }
        }
    } catch(e) {
        alert("Network error.");
        if(btn) { btn.disabled = false; btn.innerHTML = 'Call Next'; }
    }
}

function override(tokenId) {
    let newUrg = prompt("Enter new Urgency (1-5):");
    if(!newUrg) return;
    
    let reason = prompt("Enter reason for override:");
    if(!reason) return;

    fetch('../api/queue.php?action=override', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `token_id=${tokenId}&new_urgency=${newUrg}&reason=${reason}`
    }).then(res => res.json()).then(data => {
        if(data.status === 'success') window.location.reload();
        else alert(data.message);
    });}
