import axios from 'axios';
import Cookies from 'js-cookie'

export default {
    namespaced: true,
    state: {
        authenticated: false,
        token: null,
        user: {}
    },
    getters: {
        authenticated(state) {
            return state.authenticated
        },
        user(state) {
            return state.user
        }
    },
    mutations: {
        SET_AUTHENTICATED(state, value) {
            state.authenticated = value
        },
        SET_USER(state, value) {
            state.user = value
        },
        SAVE_TOKEN (state, { token, remember }) {
            state.token = token
            Cookies.set('token', token, { expires: remember ? 365 : null, sameSite: 'strict' })
        },
    },
    actions: {
        saveToken ({ commit, dispatch }, payload) {
            commit('SAVE_TOKEN', payload)
        },
        async login({commit}) {
            try {
                const { data } = await axios.get('/api/user');
                commit('SET_USER', data);
                commit('SET_AUTHENTICATED', true);
            } catch ({ res }) {
                commit('SET_USER', {});
                commit('SET_AUTHENTICATED', false);
            }
        },
        async getUser({commit}) {
            try {
                const { data } = await axios.get('/api/user');
                if (data.success) {
                    commit('SET_USER', data.data);
                    commit('SET_AUTHENTICATED', true);
                }
            } catch ({ res }) {
                commit('SET_USER', {});
                commit('SET_AUTHENTICATED', false);
            }
        },
        logout({commit}) {
            commit('SET_USER', {})
            commit('SET_AUTHENTICATED', false)
        }
    }
}
