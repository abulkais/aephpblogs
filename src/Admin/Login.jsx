

import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import axios from 'axios';
import { toast, ToastContainer } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';

const Login = ({ onLogin }) => {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const navigate = useNavigate();

    const handleLogin = async (e) => {
        e.preventDefault();

        setLoading(true);
        setError('');
        try {
            if (!email) {
                toast.error('User is required');
                setLoading(false);
                return;
            }

            if (!password) {
                toast.error('Password is required');
                setLoading(false);
                return;
            }

            const response = await axios.post('https://blogbackend.sisgain.com/api/login', { email, password });
            if (response.data === 'Login successful') {
                localStorage.setItem('isLoggedIn', 'true'); // Save login status
                onLogin(); // Update parent state
                navigate('/admin/dashboard');
            } else {
                setError('Invalid email or password');
                toast.error('Invalid email or password');
            }
        } catch (error) {
            setError('An error occurred during login');
            toast.error('An error occurred during login');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container">
            <ToastContainer />
            <div className="login_container">
                <div className="login_box">
                    <h1>Login</h1>
                    <p>Please sign in to access the admin panel</p>
                    {error && <p className="error-message">{error}</p>}
                    <form onSubmit={handleLogin}>
                        <div className="form-group">
                            <input
                                type="text"
                                placeholder="User"
                                className="form-control"
                                value={email}
                                onChange={(e) => setEmail(e.target.value)}
                            />
                        </div>
                        <div className="form-group">
                            <input
                                type="password"
                                placeholder="Password"
                                className="form-control"
                                value={password}
                                onChange={(e) => setPassword(e.target.value)}
                            />
                        </div>
                        <button type="submit" disabled={loading}>
                            {loading ? 'Logging in...' : 'Login'}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    );
};

export default Login;



