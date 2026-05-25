import { defineStore } from 'pinia'
import router from '../Router/index';


export const useAuthStore = defineStore('auth', {
    state: () => {
        return {
            isAuth: localStorage.getItem('isAuth') || false,
            user: localStorage.getItem('user') ? localStorage.getItem('user') : null,
            token: localStorage.getItem('token') || null,
            roles: localStorage.getItem('roles') || null,
        }
      },
      getters: {
        getisAuth: state => state.isAuth,
        getUser: state => state.user,
        getToken: state => state.token,
        getRoles: state => state.roles,
        },

    actions: {
        login(payload) {
            return new Promise((resolve, reject) => {
                const user = { "email": payload.username, "password": payload.password };
                axios.post('/api/login', user)
                    .then(response => {
                        this.$state.isAuth = true;
                        this.$state.user = response.data.user;
                        this.$state.token = response.data.token;
                        this.$state.roles = response.data.user.role;
                        localStorage.setItem('isAuth', true);
                        localStorage.setItem('user', JSON.stringify(response.data.user));
                        localStorage.setItem('token', response.data.token);
                        localStorage.setItem('roles', response.data.user.role);
                        resolve(response);
                    }).catch(error => {
                        reject(error);
                    });
            });
        },
        logout() {
            this.$state.isAuth = false;
            this.$state.user = null;
            this.$state.token = null;
            localStorage.removeItem('isAuth');
            localStorage.removeItem('user');
            localStorage.removeItem('token');
            localStorage.removeItem('roles');
            router.push('/');
        }

    },

  })
