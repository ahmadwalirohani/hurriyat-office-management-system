import { api } from 'src/boot/axios';

type user_type = 'user';
const USER_KEY: string | user_type = 'user';

const USER_SERVICE = {
  /**
   * Get the all users.
   * @returns {JSON} created users.
   */
  getUser: async (): Promise<Array<any>> => {
    const response = await api.get('/users');
    return (await response).data as Array<any>;
  },
  /**
   * Save user details in LocalStorage.
   * @param  {Object} user User details object obtained by server.
   * @returns {void}
   */
  saveUser: (user: any) => localStorage.setItem(USER_KEY, JSON.stringify(user)),
  /**
   * Remove all user details from LocalStorage.
   * @returns {void}
   */
  removeUser: () => localStorage.removeItem(USER_KEY),
  /**
   * check user is authenticated.
   * @returns {boolean}
   */
  isAuthenticated: (): boolean =>
    !!(
      localStorage.getItem('userData') &&
      eval(localStorage.getItem('accessToken') as any)
    ),
};

export { USER_SERVICE };
