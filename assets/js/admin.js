const userRoleFilter = document.getElementById('userRoleFilter');
const userIdSearch = document.getElementById('userIdSearch');
const userRows = document.querySelectorAll('#usersTable tbody tr[data-role]');
const usersEmpty = document.getElementById('usersEmpty');

if (userRoleFilter && userIdSearch && userRows.length && usersEmpty) {
  const filterUsers = () => {
    const selectedRole = userRoleFilter.value;
    const idQuery = userIdSearch.value.trim().toLocaleLowerCase();
    let visibleRows = 0;

    userRows.forEach((row) => {
      const matchesRole = !selectedRole || row.dataset.role === selectedRole;
      const matchesId = !idQuery || row.dataset.id.toLocaleLowerCase().includes(idQuery);
      row.hidden = !(matchesRole && matchesId);
      if (!row.hidden) visibleRows += 1;
    });

    usersEmpty.hidden = visibleRows > 0;
  };

  userRoleFilter.addEventListener('change', filterUsers);
  userIdSearch.addEventListener('input', filterUsers);
}

const requestOpenDate = document.getElementById('requestOpenDate');
const signingStartDate = document.getElementById('signingStartDate');
const signingEndDate = document.getElementById('signingEndDate');

if (requestOpenDate && signingStartDate && signingEndDate) {
  const syncScheduleDateLimits = () => {
    signingStartDate.min = requestOpenDate.value;
    signingEndDate.min = signingStartDate.value || requestOpenDate.value;
  };

  requestOpenDate.addEventListener('input', syncScheduleDateLimits);
  signingStartDate.addEventListener('input', syncScheduleDateLimits);
  syncScheduleDateLimits();
}
