import React from 'react';

export const Logo = ({ className = '', textClassName = '', iconSize = 40, showText = true }) => {
  return (
    <div className={`flex items-center gap-2 ${className}`}>
      {/* Icon Mark */}
      <svg 
        width={iconSize} 
        height={iconSize} 
        viewBox="0 0 120 120" 
        fill="none" 
        xmlns="http://www.w3.org/2000/svg"
        className="flex-shrink-0"
      >
        <defs>
          <linearGradient id="maviqGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stopColor="#2563EB" />
            <stop offset="50%" stopColor="#8B5CF6" />
            <stop offset="100%" stopColor="#DB2777" />
          </linearGradient>
        </defs>
        
        {/* Soft glowing background circle */}
        <circle cx="60" cy="60" r="50" fill="url(#maviqGradient)" opacity="0.1" />
        
        {/* The 'M' Shape */}
        <path 
          d="M25 85 V 45 C 25 25, 45 25, 45 45 L 60 70 L 75 45 C 75 25, 95 25, 95 45 V 85" 
          fill="none"
          stroke="url(#maviqGradient)" 
          strokeWidth="14" 
          strokeLinecap="round" 
          strokeLinejoin="round" 
        />
        
        {/* Decorative dot representing a node / tech */}
        <circle cx="60" cy="85" r="7" fill="#DB2777" />
      </svg>
      
      {/* Brand Text */}
      {showText && (
        <span className={`font-extrabold tracking-tight text-3xl bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-pink-600 dark:from-blue-400 dark:to-pink-400 ${textClassName}`}>
          Maviq
        </span>
      )}
    </div>
  );
};
