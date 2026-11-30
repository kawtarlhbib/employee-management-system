import { BaseUrl } from "../config/config.js";

const usersApi = {

    getAll_users: () => {
        return fetch(`${BaseUrl}?url=users/getAll`)
            .then(res => res.json());
    },

    create_users: (data) => {
        return fetch(`${BaseUrl}?url=users/create`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        }).then(res => res.json());
    },

    update_users: (id, data) => {
        return fetch(`${BaseUrl}?url=users/update&id=${id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        }).then(res => res.json());
    },

    remove_users: (id) => {
        return fetch(`${BaseUrl}?url=users/delete&id=${id}`, {
            method: "DELETE"
        }).then(res => res.json());
    },

    login: (data) => {
        return fetch(`${BaseUrl}?url=users/login`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        }).then(res => res.json());
    }

};

export default usersApi;