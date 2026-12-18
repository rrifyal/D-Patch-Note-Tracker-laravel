/* =========================================================================
   Patch Note Tracker — interaksi ringan tanpa build tool.
   Tema, sidebar mobile, toggle password, isi akun demo, toast, dialog
   konfirmasi hapus, dan baris perubahan patch note dinamis.
   ========================================================================= */
(function () {
  'use strict';

  var root = document.documentElement;

  /* ---------------------------------------------------------------------
     Tema terang / gelap (tersimpan di localStorage: pnt-theme)
     --------------------------------------------------------------------- */
  function currentTheme() {
    return root.classList.contains('dark') ? 'dark' : 'light';
  }

  function syncThemeButtons(theme) {
    var nextLabel = theme === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
      button.setAttribute('aria-label', nextLabel);
      button.setAttribute('title', nextLabel);
    });
  }

  function applyTheme(theme, persist) {
    var isDark = theme === 'dark';
    root.classList.toggle('dark', isDark);

    if (persist) {
      try {
        localStorage.setItem('pnt-theme', isDark ? 'dark' : 'light');
      } catch (error) {
        // localStorage tidak tersedia: tema tetap berganti untuk sesi ini.
      }
    }

    syncThemeButtons(isDark ? 'dark' : 'light');

    if (persist) {
      window.dispatchEvent(new CustomEvent('pnt:theme-changed', { detail: { theme: isDark ? 'dark' : 'light' } }));
    }
  }

  syncThemeButtons(currentTheme());

  document.addEventListener('click', function (event) {
    var toggle = event.target.closest('[data-theme-toggle]');
    if (!toggle) {
      return;
    }

    applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
  });

  /* ---------------------------------------------------------------------
     Sidebar mobile (drawer)
     --------------------------------------------------------------------- */
  var shell = document.getElementById('app-shell');
  var sidebarToggle = document.getElementById('sidebar-toggle');
  var sidebarBackdrop = document.getElementById('sidebar-backdrop');

  function setSidebar(open) {
    if (!shell || !sidebarToggle || !sidebarBackdrop) {
      return;
    }

    shell.classList.toggle('sidebar-open', open);
    sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    sidebarBackdrop.hidden = !open;
  }

  if (shell && sidebarToggle && sidebarBackdrop) {
    sidebarToggle.addEventListener('click', function () {
      setSidebar(!shell.classList.contains('sidebar-open'));
    });

    sidebarBackdrop.addEventListener('click', function () {
      setSidebar(false);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && shell.classList.contains('sidebar-open')) {
        setSidebar(false);
        sidebarToggle.focus();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 960 && shell.classList.contains('sidebar-open')) {
        setSidebar(false);
      }
    });
  }

  /* ---------------------------------------------------------------------
     Toggle tampilkan / sembunyikan password
     --------------------------------------------------------------------- */
  document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    var target = document.querySelector(button.getAttribute('data-password-toggle'));

    if (!target) {
      return;
    }

    button.addEventListener('click', function () {
      var show = target.type === 'password';
      target.type = show ? 'text' : 'password';
      button.textContent = show ? 'Sembunyikan' : 'Lihat';
      button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
  });

  /* ---------------------------------------------------------------------
     Isi Akun Demo (hanya mengisi kolom, tidak login otomatis)
     --------------------------------------------------------------------- */
  document.querySelectorAll('[data-fill-demo]').forEach(function (button) {
    button.addEventListener('click', function () {
      var email = document.getElementById('email');
      var password = document.getElementById('password');

      if (email) {
        email.value = button.getAttribute('data-demo-email') || '';
        email.dispatchEvent(new Event('input', { bubbles: true }));
      }

      if (password) {
        password.value = button.getAttribute('data-demo-password') || '';
        password.dispatchEvent(new Event('input', { bubbles: true }));
      }

      document.querySelectorAll('.input.is-invalid').forEach(function (input) {
        input.classList.remove('is-invalid');
      });
      document.querySelectorAll('.auth-form-wrap .field-error, .auth-form-wrap .alert-error').forEach(function (node) {
        node.remove();
      });

      var submit = document.querySelector('.auth-form button[type="submit"]');
      if (submit) {
        submit.focus();
      }
    });
  });

  /* Hapus tanda error pada field saat pengguna mulai memperbaiki isian. */
  document.querySelectorAll('.input.is-invalid').forEach(function (input) {
    input.addEventListener('input', function () {
      input.classList.remove('is-invalid');
      var field = input.closest('.field');
      var error = field ? field.querySelector('.field-error') : null;
      if (error) {
        error.remove();
      }
    });
  });

  /* ---------------------------------------------------------------------
     Toast flash (sukses / error)
     --------------------------------------------------------------------- */
  document.querySelectorAll('[data-toast]').forEach(function (toast) {
    var closed = false;

    function closeToast() {
      if (closed) {
        return;
      }
      closed = true;
      toast.classList.add('is-hiding');

      window.setTimeout(function () {
        var region = toast.closest('.toast-region');
        toast.remove();
        if (region && region.children.length === 0) {
          region.remove();
        }
      }, 200);
    }

    var closeButton = toast.querySelector('[data-toast-close]');
    if (closeButton) {
      closeButton.addEventListener('click', closeToast);
    }

    window.setTimeout(closeToast, 6000);
  });

  /* ---------------------------------------------------------------------
     Dialog konfirmasi hapus untuk form[data-confirm]
     --------------------------------------------------------------------- */
  var confirmDialog = document.getElementById('confirm-dialog');
  var confirmMessage = document.getElementById('confirm-message');
  var confirmOk = confirmDialog ? confirmDialog.querySelector('[data-confirm-ok]') : null;
  var confirmCancel = confirmDialog ? confirmDialog.querySelector('[data-confirm-cancel]') : null;
  var pendingForm = null;
  var lastFocused = null;

  function closeConfirm(restoreFocus) {
    if (!confirmDialog || confirmDialog.hidden) {
      return;
    }

    confirmDialog.hidden = true;
    document.body.classList.remove('modal-open');
    pendingForm = null;

    if (restoreFocus && lastFocused && typeof lastFocused.focus === 'function') {
      lastFocused.focus();
    }
  }

  function openConfirm(form) {
    if (!confirmDialog || !confirmMessage) {
      return;
    }

    lastFocused = document.activeElement;
    pendingForm = form;
    confirmMessage.textContent = form.getAttribute('data-confirm') || 'Tindakan ini tidak bisa dibatalkan.';
    confirmDialog.hidden = false;
    document.body.classList.add('modal-open');

    if (confirmCancel) {
      confirmCancel.focus();
    }
  }

  document.addEventListener('submit', function (event) {
    var form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
      return;
    }

    if (form.dataset.confirmed === '1') {
      form.dataset.confirmed = '';
      return;
    }

    event.preventDefault();

    if (!confirmDialog) {
      if (window.confirm(form.getAttribute('data-confirm') || 'Lanjutkan?')) {
        form.dataset.confirmed = '1';
        form.requestSubmit();
      }
      return;
    }

    openConfirm(form);
  });

  if (confirmDialog) {
    if (confirmCancel) {
      confirmCancel.addEventListener('click', function () {
        closeConfirm(true);
      });
    }

    if (confirmOk) {
      confirmOk.addEventListener('click', function () {
        var form = pendingForm;

        if (!form) {
          closeConfirm(true);
          return;
        }

        closeConfirm(false);
        form.dataset.confirmed = '1';
        form.requestSubmit();
      });
    }

    confirmDialog.addEventListener('click', function (event) {
      if (event.target === confirmDialog) {
        closeConfirm(true);
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !confirmDialog.hidden) {
        closeConfirm(true);
      }
    });
  }

  /* ---------------------------------------------------------------------
     Form patch note: tambah / hapus baris perubahan (nested changes)
     --------------------------------------------------------------------- */
  document.querySelectorAll('[data-changes]').forEach(function (container) {
    var rows = container.querySelector('[data-change-rows]');
    var addButton = container.querySelector('[data-change-add]');
    var template = container.querySelector('template[data-change-template]');

    if (!rows || !addButton || !template) {
      return;
    }

    var nextIndex = parseInt(container.getAttribute('data-next-index') || '0', 10);
    if (isNaN(nextIndex)) {
      nextIndex = 0;
    }

    function refreshNumbers() {
      rows.querySelectorAll('[data-change-row]').forEach(function (row, index) {
        var number = row.querySelector('[data-change-num]');
        if (number) {
          number.textContent = 'Perubahan ' + (index + 1);
        }
      });
    }

    function clearErrors(row) {
      row.querySelectorAll('.field-error').forEach(function (node) {
        node.remove();
      });
      row.querySelectorAll('.is-invalid').forEach(function (input) {
        input.classList.remove('is-invalid');
      });
    }

    function bindRemove(row) {
      var removeButton = row.querySelector('[data-change-remove]');
      if (!removeButton) {
        return;
      }

      removeButton.addEventListener('click', function () {
        var allRows = rows.querySelectorAll('[data-change-row]');

        if (allRows.length <= 1) {
          // Sisakan satu baris kosong agar form tidak pernah tanpa perubahan.
          row.querySelectorAll('select').forEach(function (select) {
            select.selectedIndex = 0;
          });
          row.querySelectorAll('input[type="text"], input:not([type]), textarea').forEach(function (input) {
            input.value = '';
          });
          row.querySelectorAll('input[type="hidden"]').forEach(function (input) {
            input.value = '';
          });
          clearErrors(row);
          return;
        }

        row.remove();
        refreshNumbers();
      });
    }

    rows.querySelectorAll('[data-change-row]').forEach(bindRemove);

    addButton.addEventListener('click', function () {
      var html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
      var wrapper = document.createElement('div');
      wrapper.innerHTML = html.trim();
      var row = wrapper.firstElementChild;

      if (!row) {
        return;
      }

      rows.appendChild(row);
      bindRemove(row);
      refreshNumbers();

      var firstField = row.querySelector('select, input, textarea');
      if (firstField) {
        firstField.focus();
      }
    });

    refreshNumbers();
  });
})();
