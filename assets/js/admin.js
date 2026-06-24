/**
 * Admin AJAX — Ban / Activate users & change roles without page reload.
 * Uses the Fetch API and Bootstrap 5 toast for feedback.
 */
(function () {
    'use strict';

    // ── Toast helper ─────────────────────────────────────────
    var toastEl = document.getElementById('toast');
    if (!toastEl) return;

    var toast = new bootstrap.Toast(toastEl, { delay: 3500 });

    function showToast(message, type) {
        toastEl.className = 'toast align-items-center text-white border-0';
        toastEl.classList.add(type === 'error' ? 'bg-danger' : 'bg-success');
        toastEl.querySelector('.toast-body').textContent = message;
        toast.show();
    }

    // ── Toggle Status (Ban / Activate) ───────────────────────
    document.querySelectorAll('.toggle-status').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var userId = this.getAttribute('data-user-id');
            var row    = this.closest('tr');

            var formData = new FormData();
            formData.append('action', 'toggle_status');
            formData.append('user_id', userId);

            fetch('../api/admin.php', {
                method: 'POST',
                body:   formData,
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    var badge       = row.querySelector('.status-badge');
                    var newStatus   = data.new_status;
                    var label       = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

                    badge.textContent = label;
                    badge.className = 'badge status-badge ' +
                        (newStatus === 'active' ? 'bg-success' : 'bg-danger');

                    btn.textContent  = newStatus === 'active' ? 'Ban' : 'Activate';
                    btn.setAttribute('data-status', newStatus);
                    btn.className = 'btn btn-sm toggle-status ' +
                        (newStatus === 'active' ? 'btn-warning' : 'btn-success');

                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(function () {
                showToast('Network error. Please try again.', 'error');
            });
        });
    });

    // ── Change Role ──────────────────────────────────────────
    document.querySelectorAll('.role-select').forEach(function (select) {
        select.addEventListener('change', function () {
            var userId    = this.getAttribute('data-user-id');
            var roleId    = this.value;
            var prevValue = this.getAttribute('data-prev') || this.querySelector('option[selected]')?.value;

            var formData = new FormData();
            formData.append('action', 'change_role');
            formData.append('user_id', userId);
            formData.append('role_id', roleId);

            fetch('../api/admin.php', {
                method: 'POST',
                body:   formData,
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    this.setAttribute('data-prev', roleId);
                    showToast(data.message, 'success');
                } else {
                    this.value = prevValue;
                    showToast(data.message, 'error');
                }
            }.bind(this))
            .catch(function () {
                this.value = prevValue;
                showToast('Network error. Please try again.', 'error');
            }.bind(this));
        });
    });

})();
