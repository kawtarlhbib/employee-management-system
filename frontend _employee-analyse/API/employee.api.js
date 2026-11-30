import { BaseUrl } from "../config/config.js";

const employeeApi = {

    getAll: () => {
        return fetch(`${BaseUrl}?url=users/getAll`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 200 && data.data !== "empty") {
                    return data.data.filter(u => u.role === "employee");
                }
                return [];
            });
    },

    getTasksByEmployee: (user_id) => {
        return fetch(`${BaseUrl}?url=task/get&user_id=${user_id}`)
            .then(res => res.json())
            .then(data => (data.status === 200 && data.data !== "empty") ? data.data : []);
    },

    getAttendanceByEmployee: (user_id) => {
        return fetch(`${BaseUrl}?url=attendance/get&user_id=${user_id}`)
            .then(res => res.json())
            .then(data => (data.status === 200 && data.data !== "empty") ? data.data : []);
    },

    getPerformanceByEmployee: (user_id) => {
    return fetch(`${BaseUrl}?url=performance/month&user_id=${user_id}`)
        .then(res => res.json())
        .then(data => (data.status === 200) ? data.data : {});
},
};

export default employeeApi;