



import React, { useState } from 'react';
import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { HashRouter } from 'react-router-dom';
import Admin from './Admin/Admin';
import Login from './Admin/Login';
import BlogList from './Public/BlogList';
import PublicBlogPage from './Public/PublicBlogPage';
import CategoryPage from './Public/category/[slug]';

function App() {
  const [isLoggedIn, setIsLoggedIn] = useState(() => {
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
    <div>
      <HashRouter>
        {/* Admin Routes with HashRouter */}
        <Routes>
          <Route path="/blogs-admin" element={<Login onLogin={handleLogin} />} />
          <Route
            path="/admin/*"
            element={isLoggedIn ? <Admin onLogout={handleLogout} /> : <Navigate to="/blogs-admin" />}
          />
        </Routes>
      </HashRouter>

      <BrowserRouter>
        {/* Public Routes with BrowserRouter */}
        <Routes>
          <Route path="/blogs/:slug" element={<PublicBlogPage />} />
          <Route path="/blogs/category/:slug" element={<CategoryPage />} /> 

          <Route path="/blogs" element={<BlogList />} />
          {/* <Route path="*" element={<Navigate to="/blogs" />} /> */}
        </Routes>
      </BrowserRouter>
    </div>
  );
}

export default App;
