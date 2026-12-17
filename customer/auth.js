const form = document.querySelector('form');
const error = document.querySelector('#form-error');

form?.addEventListener('submit', async event => {
  event.preventDefault();
  error.textContent = '';

  const data = Object.fromEntries(new FormData(form));
  const action = form.id === 'login-form' ? 'login' : 'register';

  try {
    const response = await fetch(`../api/auth.php?action=${action}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    const result = await response.json();

    if (!response.ok) throw new Error(result.error || 'Terjadi kesalahan.');

    // Hanya boleh pindah ke halaman di website ini sendiri
    const redirect = new URLSearchParams(location.search).get('redirect');
    const target = new URL(redirect || 'katalog.html', location.href);
    location.href = target.origin === location.origin ? target.href : 'katalog.html';
  } catch (err) {
    error.textContent = err.message;
  }
});