<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="color-scheme" content="light">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Masuk</title>
<style>
:root{
  --primary:#142C47;
  --primary-hover:#0E2036;
  --bg:#FFFFFF;
  --card:#F3F4F6;
  --field:#FFFFFF;
  --border:#D9DDE3;
  --text:#142C47;
  --muted:#5F6B7A;
  --error:#B42318;
  box-sizing:border-box;
  padding-top:env(safe-area-inset-top,0px);
  padding-bottom:env(safe-area-inset-bottom,0px);
}
*,*::before,*::after{box-sizing:inherit}
html,body{height:100%;margin:0;background:#FFFFFF}
body{
  font-family:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
  background:var(--bg);color:var(--text);
  display:flex;align-items:center;justify-content:center;padding:24px;
}
main{width:100%;max-width:400px}
h1{font-size:1.75rem;font-weight:700;letter-spacing:-.02em;margin:0 0 6px}
.sub{margin:0 0 24px;color:var(--muted);font-size:.95rem}
.card{background:var(--card);border-radius:16px;padding:28px 24px}
label{display:block;font-size:.875rem;font-weight:600;margin-bottom:6px}
.field{margin-bottom:18px}
.input-wrap{position:relative}
input{
  width:100%;height:46px;padding:0 14px;font:inherit;font-size:.95rem;color:var(--text);
  background:var(--field);border:1px solid var(--border);border-radius:10px;outline:none;
  transition:border-color .15s, box-shadow .15s;
}
input::placeholder{color:#98A2B3}
input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(20,44,71,.15)}
input[aria-invalid="true"]{border-color:var(--error)}
.input-wrap input{padding-right:64px}
.toggle{
  position:absolute;right:6px;top:50%;transform:translateY(-50%);
  background:none;border:0;padding:8px;font:inherit;font-size:.8rem;font-weight:600;
  color:var(--muted);cursor:pointer;border-radius:6px;
}
.toggle:hover{color:var(--text)}
.toggle:focus-visible,button.submit:focus-visible,a:focus-visible{outline:2px solid var(--primary);outline-offset:2px}
.err{color:var(--error);font-size:.8rem;margin:6px 0 0}
.err:empty{display:none}
.row{display:flex;justify-content:flex-end;margin:-6px 0 20px}
.row a{font-size:.85rem;color:var(--primary);text-decoration:none;font-weight:600}
.row a:hover{text-decoration:underline}
button.submit{
  width:100%;height:48px;border:0;border-radius:10px;background:var(--primary);color:#fff;
  font:inherit;font-weight:600;font-size:.95rem;cursor:pointer;transition:background .15s;
}
button.submit:hover{background:var(--primary-hover)}
button.submit:disabled{opacity:.7;cursor:progress}
</style>
</head>
<body>
<main>
  <h1>Masuk ke akun Anda</h1>
  <p class="sub">Masukkan email dan kata sandi untuk melanjutkan.</p>

  <form class="card" id="form" novalidate>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com" required>
      <p class="err" id="email-err" role="alert"></p>
    </div>

    <div class="field">
      <label for="password">Kata sandi</label>
      <div class="input-wrap">
        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
        <button type="button" class="toggle" id="toggle" aria-label="Tampilkan kata sandi">Lihat</button>
      </div>
      <p class="err" id="pw-err" role="alert"></p>
    </div>

    <div class="row"><a href="#lupa-sandi">Lupa kata sandi?</a></div>

    <button type="submit" class="submit" id="submit">Masuk</button>
  </form>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
$(function () {
  var $form  = $('#form');
  var $email = $('#email');
  var $pw    = $('#password');
  var $btn   = $('#submit');

  var PRIMARY = '#142C47';
  var LOGIN_URL = '/login';          
  var REDIRECT_DEFAULT = '/dashboard';

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
      'Accept': 'application/json'
    }
  });

  $('#toggle').on('click', function () {
    var show = $pw.attr('type') === 'password';
    $pw.attr('type', show ? 'text' : 'password');
    $(this)
      .text(show ? 'Sembunyikan' : 'Lihat')
      .attr('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
  });

  function setErr($input, $el, msg) {
    $el.text(msg || '');
    $input.attr('aria-invalid', msg ? 'true' : 'false');
  }

  function clearErrors() {
    setErr($email, $('#email-err'), '');
    setErr($pw, $('#pw-err'), '');
  }

  function setLoading(loading) {
    $btn.prop('disabled', loading).text(loading ? 'Memproses…' : 'Masuk');
  }

  $form.on('submit', function (e) {
    e.preventDefault();
    clearErrors();

    var ok = true;
    var emailVal = $.trim($email.val());

    if (!emailVal) {
      setErr($email, $('#email-err'), 'Email wajib diisi.'); ok = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
      setErr($email, $('#email-err'), 'Format email tidak valid, contoh: nama@email.com.'); ok = false;
    }

    if (!$pw.val()) {
      setErr($pw, $('#pw-err'), 'Kata sandi wajib diisi.'); ok = false;
    }

    if (!ok) return;

    setLoading(true);

    $.ajax({
      url: LOGIN_URL,
      method: 'POST',
      contentType: 'application/json',
      dataType: 'json',
      data: JSON.stringify({ email: emailVal, password: $pw.val() })
    })
    .done(function (res) {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil masuk',
        text: (res && res.message) || 'Anda akan diarahkan ke halaman utama.',
        timer: 1500,
        timerProgressBar: true,
        showConfirmButton: false
      }).then(function () {
        window.location.href = (res && res.redirect) || REDIRECT_DEFAULT;
      });
    })
    .fail(function (xhr) {
      var res = xhr.responseJSON || {};
      var title = 'Gagal masuk';
      var text  = res.message || 'Terjadi kesalahan. Silakan coba lagi.';

      if (xhr.status === 422 && res.errors) {
        if (res.errors.email)    setErr($email, $('#email-err'), res.errors.email[0]);
        if (res.errors.password) setErr($pw, $('#pw-err'), res.errors.password[0]);
        text = res.message || 'Periksa kembali data yang Anda masukkan.';
      } else if (xhr.status === 401) {
        text = res.message || 'Email atau kata sandi salah.';
      } else if (xhr.status === 419) {
        title = 'Sesi berakhir';
        text  = 'Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.';
      } else if (xhr.status === 429) {
        title = 'Terlalu banyak percobaan';
        text  = res.message || 'Coba lagi beberapa saat lagi.';
      } else if (xhr.status === 0) {
        title = 'Tidak ada koneksi';
        text  = 'Periksa koneksi internet Anda lalu coba lagi.';
      }

      Swal.fire({
        icon: 'error',
        title: title,
        text: text,
        confirmButtonText: 'Tutup',
        confirmButtonColor: PRIMARY
      });
    })
    .always(function () {
      setLoading(false);
    });
  });
});
</script>
</body>
</html>