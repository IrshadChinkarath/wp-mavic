import React from 'react';
import { Play, Code, MessageCircle, Briefcase, Mail, Phone, MapPin, ArrowRight, CheckCircle2 } from 'lucide-react';
import { Logo } from './components/Logo';

function App() {
  return (
    <div className="min-h-screen bg-white">
      {/* Header / Navbar */}
      <header className="absolute top-0 left-0 w-full z-50">
        <div className="container mx-auto px-6 py-6 flex justify-between items-center">
          <Logo />
          
          <nav className="hidden md:flex items-center gap-8 text-primary font-medium">
            <a href="#home" className="hover:text-blue-600 transition-colors">Home</a>
            <a href="#about" className="hover:text-blue-600 transition-colors">About Us</a>
            <a href="#products" className="hover:text-blue-600 transition-colors">Products</a>
            <a href="#services" className="hover:text-blue-600 transition-colors">Services</a>
            <a href="#contact" className="hover:text-blue-600 transition-colors">Contact</a>
          </nav>
          
          <button className="hidden md:block bg-accent text-white px-6 py-2.5 rounded-full font-medium hover:bg-pink-600 transition-colors shadow-lg shadow-pink-200">
            Get a Quote
          </button>
        </div>
      </header>

      {/* Hero Section */}
      <section id="home" className="hero-bg min-h-[85vh] pt-32 pb-24 relative flex items-center overflow-hidden">
        <div className="container mx-auto px-6 relative z-10">
          <div className="flex flex-col lg:flex-row items-center gap-12">
            
            {/* Left Content */}
            <div className="lg:w-1/2 flex flex-col items-start text-left pt-10">
              <h1 className="text-5xl lg:text-[60px] font-bold text-primary leading-[1.15] mb-6">
                Empowering Business<br />
                with Next-Gen<br />
                Software Solutions.
              </h1>
              <p className="text-gray-500 text-lg mb-10 max-w-md leading-relaxed">
                Transform your operations with our advanced ERP systems and intelligent automated trading bots.
              </p>
              
              <div className="flex items-center gap-6">
                <button className="flex items-center justify-center w-14 h-14 rounded-full bg-white text-blue-700 shadow-[0_0_0_8px_rgba(255,255,255,0.4)] shadow-blue-100 hover:scale-105 transition-transform">
                  <Play size={20} fill="currentColor" className="ml-1" />
                </button>
                <button className="bg-accent text-white px-8 py-3.5 rounded-full font-semibold hover:bg-pink-600 transition-colors shadow-lg shadow-pink-200">
                  Contact us
                </button>
              </div>
            </div>
            
            {/* Right Content / Illustration */}
            <div className="lg:w-1/2 relative mt-16 lg:mt-0">
              <div className="relative w-full aspect-[4/3] flex items-center justify-center">
                {/* Dashboard Frame */}
                <div className="absolute top-0 right-10 w-full max-w-lg bg-white rounded-xl shadow-2xl p-6 border border-gray-100 z-0">
                  <div className="flex gap-2 mb-6 border-b border-gray-100 pb-4">
                    <div className="w-1/2 h-2 rounded bg-blue-100"></div>
                    <div className="w-1/4 h-2 rounded bg-gray-100"></div>
                  </div>
                  <div className="flex gap-6">
                    {/* Fake Chart */}
                    <div className="w-2/3 h-48 rounded bg-gray-50 border border-gray-100 flex items-end justify-between p-4 gap-2">
                       <div className="w-1/5 bg-blue-500 h-[60%] rounded-t-md"></div>
                       <div className="w-1/5 bg-blue-400 h-[80%] rounded-t-md"></div>
                       <div className="w-1/5 bg-accent h-[100%] rounded-t-md"></div>
                       <div className="w-1/5 bg-blue-600 h-[40%] rounded-t-md"></div>
                    </div>
                    {/* Fake Text lines */}
                    <div className="w-1/3 flex flex-col gap-4">
                      <div className="h-3 bg-gray-200 rounded w-full"></div>
                      <div className="h-3 bg-gray-200 rounded w-5/6"></div>
                      <div className="h-3 bg-gray-200 rounded w-full"></div>
                      <div className="h-3 bg-gray-200 rounded w-4/6"></div>
                      <div className="h-3 bg-gray-200 rounded w-full"></div>
                    </div>
                  </div>
                </div>
                
                {/* Abstract Elements */}
                <div className="absolute left-10 bottom-20 w-32 h-32 bg-blue-600 rounded-full mix-blend-multiply filter blur-2xl opacity-40 animate-pulse"></div>
                <div className="absolute right-20 top-20 w-32 h-32 bg-accent rounded-full mix-blend-multiply filter blur-2xl opacity-30 animate-pulse delay-1000"></div>
                
                {/* Floating Block */}
                <div className="absolute -bottom-10 left-20 z-10 w-64 h-24 bg-blue-500 rounded-lg shadow-lg flex items-center justify-center text-white font-bold transform -rotate-3 hover:rotate-0 transition-transform cursor-pointer">
                  High Performance ERP
                </div>
                
                <div className="absolute bottom-10 right-0 z-10 w-48 h-16 bg-white rounded-lg shadow-xl flex items-center px-4 gap-3">
                  <div className="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div>
                  <div>
                    <div className="text-sm font-bold text-gray-800">Trading Bots</div>
                    <div className="text-xs text-gray-400">Active</div>
                  </div>
                </div>
              </div>
            </div>
            
          </div>
        </div>
      </section>

      {/* Services Section Placeholder */}
      <section id="services" className="py-24 bg-white relative z-20">
        <div className="container mx-auto px-6 text-center">
          <h2 className="text-3xl font-bold text-primary mb-4">Our Services</h2>
          <p className="text-gray-500 mb-16 max-w-2xl mx-auto">We provide the best software solutions for your business.</p>
          
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div className="p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow bg-white text-left">
              <div className="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-6">
                <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
              </div>
              <h3 className="text-xl font-bold text-primary mb-3">Enterprise ERP</h3>
              <p className="text-gray-500">Comprehensive management solutions for Hospitals, Textiles, and Retail.</p>
            </div>
            
            <div className="p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow bg-white text-left">
              <div className="w-16 h-16 rounded-2xl bg-pink-50 text-accent flex items-center justify-center mb-6">
                <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
              </div>
              <h3 className="text-xl font-bold text-primary mb-3">Trading Bots</h3>
              <p className="text-gray-500">Intelligent automated trading algorithms for high-frequency trading.</p>
            </div>
            
            <div className="p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow bg-white text-left">
              <div className="w-16 h-16 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center mb-6">
                <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
              </div>
              <h3 className="text-xl font-bold text-primary mb-3">Custom Software</h3>
              <p className="text-gray-500">Tailor-made web and mobile applications designed for your specific needs.</p>
            </div>
          </div>
        </div>
      </section>
      {/* Products Section */}
      <section id="products" className="py-24 bg-gray-50 relative z-20">
        <div className="container mx-auto px-6">
          <div className="text-center mb-16">
            <h2 className="text-3xl font-bold text-primary mb-4">Our Products</h2>
            <p className="text-gray-500 max-w-2xl mx-auto">Explore our suite of innovative software solutions designed to scale your business.</p>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
            {/* Product 1 */}
            <div className="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 flex flex-col md:flex-row">
              <div className="md:w-2/5 bg-blue-600 flex items-center justify-center p-8 group-hover:bg-blue-700 transition-colors">
                 <div className="text-white text-center">
                    <svg className="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <h3 className="text-2xl font-bold">Maviq ERP</h3>
                 </div>
              </div>
              <div className="md:w-3/5 p-8 flex flex-col justify-center">
                <h4 className="text-xl font-bold text-primary mb-2">Complete Business Management</h4>
                <p className="text-gray-500 mb-6">A unified platform to manage HR, Payroll, Inventory, and Sales. Built for modern enterprises.</p>
                <ul className="space-y-3 mb-8">
                  <li className="flex items-center text-sm text-gray-600"><CheckCircle2 size={16} className="text-green-500 mr-2" /> Real-time Analytics</li>
                  <li className="flex items-center text-sm text-gray-600"><CheckCircle2 size={16} className="text-green-500 mr-2" /> Cloud-based & Secure</li>
                  <li className="flex items-center text-sm text-gray-600"><CheckCircle2 size={16} className="text-green-500 mr-2" /> Mobile Friendly App</li>
                </ul>
                <button className="flex items-center text-blue-600 font-semibold group-hover:text-blue-800 transition-colors">
                  Learn more <ArrowRight size={18} className="ml-2 group-hover:translate-x-1 transition-transform" />
                </button>
              </div>
            </div>
            
            {/* Product 2 */}
            <div className="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 flex flex-col md:flex-row">
              <div className="md:w-2/5 bg-accent flex items-center justify-center p-8 group-hover:bg-pink-600 transition-colors">
                 <div className="text-white text-center">
                    <svg className="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    <h3 className="text-2xl font-bold">AuraFlows</h3>
                 </div>
              </div>
              <div className="md:w-3/5 p-8 flex flex-col justify-center">
                <h4 className="text-xl font-bold text-primary mb-2">Automated Trading Bot</h4>
                <p className="text-gray-500 mb-6">High-frequency trading algorithms powered by AI to maximize your market returns.</p>
                <ul className="space-y-3 mb-8">
                  <li className="flex items-center text-sm text-gray-600"><CheckCircle2 size={16} className="text-green-500 mr-2" /> Smart Money Concepts</li>
                  <li className="flex items-center text-sm text-gray-600"><CheckCircle2 size={16} className="text-green-500 mr-2" /> Risk Management Built-in</li>
                  <li className="flex items-center text-sm text-gray-600"><CheckCircle2 size={16} className="text-green-500 mr-2" /> 24/7 Market Scanning</li>
                </ul>
                <button className="flex items-center text-accent font-semibold group-hover:text-pink-700 transition-colors">
                  Learn more <ArrowRight size={18} className="ml-2 group-hover:translate-x-1 transition-transform" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Team Section */}
      <section id="team" className="py-24 bg-white relative z-20">
        <div className="container mx-auto px-6">
          <div className="text-center mb-16">
            <h2 className="text-3xl font-bold text-primary mb-4">Meet Our Experts</h2>
            <p className="text-gray-500 max-w-2xl mx-auto">The brilliant minds behind our innovative solutions.</p>
          </div>
          
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            {[1, 2, 3, 4].map((member) => (
              <div key={member} className="group relative bg-gray-50 rounded-2xl p-6 text-center hover:-translate-y-2 transition-transform duration-300">
                <div className="w-24 h-24 mx-auto rounded-full bg-blue-100 overflow-hidden mb-4 border-4 border-white shadow-lg">
                  <img src={`https://i.pravatar.cc/150?img=${member + 10}`} alt="Team Member" className="w-full h-full object-cover" />
                </div>
                <h3 className="text-lg font-bold text-primary mb-1">
                  {['Irshad C', 'Alex Morgan', 'Sarah Chen', 'David Kim'][member-1]}
                </h3>
                <p className="text-sm text-accent font-medium mb-4">
                  {['CEO & Founder', 'Lead Developer', 'Product Manager', 'Trading Expert'][member-1]}
                </p>
                <div className="flex justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                  <a href="#" className="w-8 h-8 rounded-full bg-white text-gray-400 hover:text-blue-600 hover:shadow-md flex items-center justify-center transition-all"><Code size={16} /></a>
                  <a href="#" className="w-8 h-8 rounded-full bg-white text-gray-400 hover:text-blue-400 hover:shadow-md flex items-center justify-center transition-all"><MessageCircle size={16} /></a>
                  <a href="#" className="w-8 h-8 rounded-full bg-white text-gray-400 hover:text-blue-700 hover:shadow-md flex items-center justify-center transition-all"><Briefcase size={16} /></a>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Get in Touch / Contact Section */}
      <section id="contact" className="py-24 bg-blue-600 relative z-20 overflow-hidden">
        {/* Abstract Background Elements */}
        <div className="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
        <div className="absolute bottom-0 left-0 w-80 h-80 bg-pink-500 opacity-20 rounded-full blur-3xl transform -translate-x-1/3 translate-y-1/3"></div>
        
        <div className="container mx-auto px-6 relative z-10">
          <div className="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row">
            
            {/* Contact Info */}
            <div className="lg:w-2/5 bg-primary p-12 text-white flex flex-col justify-between">
              <div>
                <h3 className="text-3xl font-bold mb-6">Let's talk!</h3>
                <p className="text-blue-200 mb-10 leading-relaxed">
                  Have a project in mind or need assistance? Fill out the form and our team will get back to you within 24 hours.
                </p>
                
                <div className="space-y-6">
                  <div className="flex items-start gap-4">
                    <div className="w-10 h-10 rounded-full bg-blue-800/50 flex items-center justify-center shrink-0">
                      <Mail size={18} className="text-blue-300" />
                    </div>
                    <div>
                      <p className="text-sm text-blue-300 font-medium mb-1">Email us</p>
                      <p className="text-white">hello@maviq.com</p>
                    </div>
                  </div>
                  <div className="flex items-start gap-4">
                    <div className="w-10 h-10 rounded-full bg-blue-800/50 flex items-center justify-center shrink-0">
                      <Phone size={18} className="text-blue-300" />
                    </div>
                    <div>
                      <p className="text-sm text-blue-300 font-medium mb-1">Call us</p>
                      <p className="text-white">+1 (555) 123-4567</p>
                    </div>
                  </div>
                  <div className="flex items-start gap-4">
                    <div className="w-10 h-10 rounded-full bg-blue-800/50 flex items-center justify-center shrink-0">
                      <MapPin size={18} className="text-blue-300" />
                    </div>
                    <div>
                      <p className="text-sm text-blue-300 font-medium mb-1">Visit us</p>
                      <p className="text-white leading-relaxed">123 Innovation Drive,<br/>Tech City, TC 90210</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            {/* Contact Form */}
            <div className="lg:w-3/5 p-12">
              <h3 className="text-2xl font-bold text-gray-800 mb-8">Send us a Message</h3>
              <form className="space-y-6">
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <label className="block text-sm font-medium text-gray-600 mb-2">First Name</label>
                    <input type="text" className="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="John" />
                  </div>
                  <div>
                    <label className="block text-sm font-medium text-gray-600 mb-2">Last Name</label>
                    <input type="text" className="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Doe" />
                  </div>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-600 mb-2">Email Address</label>
                  <input type="email" className="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="john@example.com" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-600 mb-2">Message</label>
                  <textarea rows="4" className="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none" placeholder="How can we help you?"></textarea>
                </div>
                <button type="button" className="w-full bg-blue-600 text-white font-bold py-4 rounded-lg hover:bg-blue-700 transition-colors shadow-lg shadow-blue-200">
                  Send Message
                </button>
              </form>
            </div>
            
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-gray-900 text-gray-300 pt-20 pb-10">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <div className="col-span-1 lg:col-span-1">
              <div className="mb-6">
                <Logo textClassName="text-white" />
              </div>
              <p className="text-gray-400 mb-6 leading-relaxed text-sm">
                Next-gen software solutions transforming businesses with smart ERP systems and automated trading algorithms.
              </p>
              <div className="flex gap-4">
                <a href="#" className="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors"><MessageCircle size={18} /></a>
                <a href="#" className="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors"><Briefcase size={18} /></a>
                <a href="#" className="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors"><Code size={18} /></a>
              </div>
            </div>
            
            <div>
              <h4 className="text-white font-bold mb-6">Company</h4>
              <ul className="space-y-4 text-sm">
                <li><a href="#" className="hover:text-blue-400 transition-colors">About Us</a></li>
                <li><a href="#" className="hover:text-blue-400 transition-colors">Careers</a></li>
                <li><a href="#" className="hover:text-blue-400 transition-colors">News & Blog</a></li>
                <li><a href="#" className="hover:text-blue-400 transition-colors">Contact</a></li>
              </ul>
            </div>
            
            <div>
              <h4 className="text-white font-bold mb-6">Products</h4>
              <ul className="space-y-4 text-sm">
                <li><a href="#" className="hover:text-blue-400 transition-colors">Maviq ERP</a></li>
                <li><a href="#" className="hover:text-blue-400 transition-colors">AuraFlows Bot</a></li>
                <li><a href="#" className="hover:text-blue-400 transition-colors">Custom Development</a></li>
                <li><a href="#" className="hover:text-blue-400 transition-colors">Pricing</a></li>
              </ul>
            </div>
            
            <div>
              <h4 className="text-white font-bold mb-6">Newsletter</h4>
              <p className="text-sm text-gray-400 mb-4">Subscribe to our newsletter to get latest updates.</p>
              <div className="flex bg-gray-800 rounded-lg p-1">
                <input type="email" placeholder="Your email" className="bg-transparent w-full px-4 py-2 text-sm focus:outline-none text-white" />
                <button className="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                  Subscribe
                </button>
              </div>
            </div>
          </div>
          
          <div className="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">
            <p>&copy; {new Date().getFullYear()} Maviq. All rights reserved.</p>
            <div className="flex gap-6">
              <a href="#" className="hover:text-white transition-colors">Privacy Policy</a>
              <a href="#" className="hover:text-white transition-colors">Terms of Service</a>
            </div>
          </div>
        </div>
      </footer>
    </div>
  );
}

export default App;
