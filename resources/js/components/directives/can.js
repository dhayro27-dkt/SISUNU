import { ref } from 'vue';
import axios from 'axios';

export const can = {
  async mounted(el, binding) {
    const { value: permission } = binding;

    const loading = ref(true);
    const loadingWatcher = ref(null);
    const originalContent = el.innerHTML;
    el.innerHTML = ""+
      "<div class='spinner-border spinner-border-sm text-primary me-2' role='status'>"+
        "<span class='visually-hidden'>Cargando...</span>"+
      "</div>";

    axios.get('/settings/users/permissions')
    .then(response => {
      const userPermissions = response.data;
      if (!userPermissions.includes(permission)) {
        el.style.display = 'none';
        el.innerHTML = '';
      } else {
        el.innerHTML = originalContent;
      }
      loading.value = false;
    })
    .catch(error => {
      console.error(error);
      loading.value = false;
    });

    loadingWatcher.value = setInterval(() => {
      if (!loading.value) {
        clearInterval(loadingWatcher.value);
      }
    }, 100);
  }
};