import React, { createContext, useContext, useState, useEffect } from 'react';
import { useGetMe } from '@workspace/api-client-react';
import { useLocation } from 'wouter';
import { jwtDecode } from 'jwt-decode';

interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'buyer' | 'supplier';
}

interface AuthContextType {
  user: User | null;
  token: string | null;
  isLoading: boolean;
  login: (token: string, user: User) => void;
  logout: () => void;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [token, setToken] = useState<string | null>(localStorage.getItem('agrillion_token'));
  const [user, setUser] = useState<User | null>(null);
  const [_, setLocation] = useLocation();

  // Fetch current user if we have a token
  const { data: meData, isLoading: isMeLoading, isError } = useGetMe({
    query: {
      enabled: !!token,
      retry: false,
    }
  });

  useEffect(() => {
    if (meData) {
      setUser(meData);
    } else if (isError) {
      // Token might be invalid/expired
      logout();
    }
  }, [meData, isError]);

  const login = (newToken: string, userData: User) => {
    localStorage.setItem('agrillion_token', newToken);
    setToken(newToken);
    setUser(userData);
  };

  const logout = () => {
    localStorage.removeItem('agrillion_token');
    setToken(null);
    setUser(null);
    setLocation('/login');
  };

  return (
    <AuthContext.Provider value={{ 
      user, 
      token, 
      isLoading: !!token && isMeLoading, 
      login, 
      logout 
    }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (context === undefined) {
    throw new Error('useAuth must be used within an AuthProvider');
  }
  return context;
}
