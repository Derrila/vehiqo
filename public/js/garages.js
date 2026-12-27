const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

async function patchJson(url, data) {
    const response = await fetch(url, {
        method: 'PATCH',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(data),
    });
    const result = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(result.message || 'La mise à jour a échoué.');
    return result;
}

document.querySelectorAll('[data-garage]').forEach(button => {
    button.addEventListener('click', async () => {
        const { garage, status } = button.dataset;
        if (!window.confirm(`Confirmer : ${status} ce garage ?`)) return;

        let motif_refus;
        if (status === 'refuse') {
            motif_refus = window.prompt('Motif du refus :');
            if (motif_refus === null || !motif_refus.trim()) return;
        }

        button.disabled = true;
        try {
            const result = await patchJson(`/admin/garages/${garage}`, { status, motif_refus });
            const badge = document.getElementById(`status-${garage}`);
            badge.textContent = result.status.replaceAll('_', ' ');
            badge.className = `badge text-bg-${status === 'valide' ? 'success' : 'danger'}`;
            window.location.reload();
        } catch (error) {
            window.alert(error.message);
            button.disabled = false;
        }
    });
});

document.querySelectorAll('[data-user]').forEach(button => {
    button.addEventListener('click', async () => {
        const { user, status } = button.dataset;
        if (!window.confirm(`${status === 'actif' ? 'Réactiver' : 'Suspendre'} ce compte ?`)) return;
        button.disabled = true;
        try {
            const result = await patchJson(`/admin/users/${user}/status`, { status });
            document.getElementById(`user-status-${user}`).textContent = result.status;
            button.dataset.status = result.status === 'actif' ? 'suspendu' : 'actif';
            button.textContent = result.status === 'actif' ? 'Suspendre' : 'Réactiver';
        } catch (error) {
            window.alert(error.message);
        } finally {
            button.disabled = false;
        }
    });
});
