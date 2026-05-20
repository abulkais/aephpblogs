import React, { useState, useEffect } from 'react';
import { HashRouter, Routes, Route, Navigate } from 'react-router-dom';
import Admin from './Admin/Admin-bkp';
import Login from './Admin/Login';
import BlogList from './Public/BlogList';
import PublicBlogPage from './Public/PublicBlogPage';

function App() {
  const [isLoggedIn, setIsLoggedIn] = useState(() => {
    // Initialize from localStorage to avoid losing login state on refresh
    return localStorage.getItem('isLoggedIn') === 'true';
  });

  const handleLogin = () => {
    setIsLoggedIn(true);
    localStorage.setItem('isLoggedIn', 'true');
  };

  const handleLogout = () => {
    setIsLoggedIn(false);
    localStorage.removeItem('isLoggedIn');
  };

  return (
    <HashRouter>
      <Routes>
        {/* Public routes */}
        <Route path=":slug" element={<PublicBlogPage />} />
        <Route path="/" element={<BlogList />} />

        {/* Login route */}
        <Route path="/blogs/login" element={<Login onLogin={handleLogin} />} />

        {/* Protected Admin route */}
        <Route
          path="/admin/*"
          element={isLoggedIn ? <Admin onLogout={handleLogout} /> : <Navigate to="/blogs/login" />}
        />
      </Routes>
    </HashRouter>
  );
}

export default App;
