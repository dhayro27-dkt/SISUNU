import axios from 'axios';

export function usePermissions() {
  async function fetchUserPermissions() {
    try {
      const response = await axios.get('/settings/users/permissions');
      return response.data;
    } catch (error) {
      console.error(error);
      return [];
    }
  }

  return {
    fetchUserPermissions
  };
}