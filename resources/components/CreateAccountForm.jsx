import React, { useState, useEffect } from 'react';
import { Eye, EyeOff } from 'lucide-react';

const CreateAccountForm = () => {
  const [formData, setFormData] = useState({
    gender: 'Male',
    first_name: '',
    last_name: '',
    country: 'فلسطين',
    city: 'غزة',
    email: '',
    password: ''
  });
  
  const [showPassword, setShowPassword] = useState(false);
  const [errors, setErrors] = useState({});
  const [successMessage, setSuccessMessage] = useState('');
  const [errorMessage, setErrorMessage] = useState('');

  // Check for session messages on component mount
  useEffect(() => {
    // Check for success message in URL parameters or from page load
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    const error = urlParams.get('error');
    
    if (success) {
      setSuccessMessage(success);
      // Clear URL parameters
      window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (error) {
      setErrorMessage(error);
      // Clear URL parameters
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  }, []);

 const countries = [
  'فلسطين', 'الأردن', 'مصر', 'سوريا', 'لبنان', 'السعودية', 'الإمارات',
  'قطر', 'الكويت', 'البحرين', 'عمان', 'العراق', 'اليمن', 'السودان',
  'ليبيا', 'تونس', 'الجزائر', 'المغرب', 'موريتانيا'
];

const cities = {
  'فلسطين': ['غزة', 'القدس', 'رام الله', 'نابلس', 'الخليل', 'بيت لحم', 'جنين', 'طولكرم', 'أريحا', 'رفح'],
  'الأردن': ['عمان', 'إربد', 'الزرقاء', 'السلط', 'المفرق', 'الكرك', 'معان', 'العقبة', 'جرش', 'مادبا'],
  'مصر': ['القاهرة', 'الإسكندرية', 'الجيزة', 'شرم الشيخ', 'الأقصر', 'أسوان', 'بورسعيد', 'السويس', 'دمياط', 'طنطا'],
  'سوريا': ['دمشق', 'حلب', 'حمص', 'حماة', 'اللاذقية', 'طرطوس', 'درعا', 'دير الزور', 'الحسكة', 'الرقة'],
  'لبنان': ['بيروت', 'طرابلس', 'صيدا', 'صور', 'زحلة', 'جبيل', 'بعلبك', 'عاليه', 'الشوف', 'النبطية'],
  'السعودية': ['الرياض', 'جدة', 'مكة', 'المدينة', 'الدمام', 'الخبر', 'تبوك', 'أبها', 'حائل', 'نجران'],
  'الإمارات': ['دبي', 'أبو ظبي', 'الشارقة', 'عجمان', 'رأس الخيمة', 'الفجيرة', 'أم القيوين', 'العين'],
  'قطر': ['الدوحة', 'الوكرة', 'الخور', 'الريان', 'أم صلال', 'الظعاين', 'الشحانية'],
  'الكويت': ['مدينة الكويت', 'حولي', 'الفروانية', 'الأحمدي', 'الجهراء', 'مبارك الكبير'],
  'البحرين': ['المنامة', 'المحرق', 'الرفاع', 'مدينة عيسى', 'سترة', 'حمد'],
  'عمان': ['مسقط', 'صلالة', 'نزوى', 'صحار', 'صور', 'البريمي', 'الرستاق'],
  'العراق': ['بغداد', 'البصرة', 'الموصل', 'أربيل', 'النجف', 'كربلاء', 'السليمانية', 'الأنبار'],
  'اليمن': ['صنعاء', 'عدن', 'تعز', 'الحديدة', 'إب', 'المكلا', 'ذمار'],
  'السودان': ['الخرطوم', 'أم درمان', 'بورتسودان', 'كسلا', 'مدني', 'الأبيض'],
  'ليبيا': ['طرابلس', 'بنغازي', 'مصراتة', 'سبها', 'الزاوية', 'درنة'],
  'تونس': ['تونس', 'صفاقس', 'سوسة', 'القيروان', 'بنزرت', 'قابس'],
  'الجزائر': ['الجزائر', 'وهران', 'قسنطينة', 'عنابة', 'باتنة', 'سطيف'],
  'المغرب': ['الرباط', 'الدار البيضاء', 'مراكش', 'فاس', 'طنجة', 'أكادير'],
  'موريتانيا': ['نواكشوط', 'نواذيبو', 'روصو', 'كيهيدي', 'أطار']
};

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  const validateForm = () => {
    return true;
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    if (validateForm()) {
      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        const response = await fetch('/register', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (response.ok) {
          if (data.success) {
            alert(data.message || 'تم إنشاء الحساب بنجاح');
            
            // Redirect to dashboard
            if (data.redirect) {
              window.location.href = data.redirect;
            } else {
              // Fallback: redirect to dashboard manually
              window.location.href = '/dashboard';
            }
          } else {
            alert(data.message || 'حدث خطأ أثناء الإرسال');
          }
        } else {
          if (data.errors) {
            setErrors(data.errors);
            alert('حدثت أخطاء في البيانات المدخلة');
          } else {
            alert(data.message || 'حدث خطأ أثناء الإرسال');
          }
        }
      } catch (error) {
        alert('حدث خطأ أثناء الإرسال');
      }
    }
  };

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center p-4" dir="rtl" style={{backgroundColor: '#F8F9FA'}}>
      {/* Success Message */}
      {successMessage && (
        <div className="absolute top-4 left-4 right-4 bg-green-50 border-r-4 border-green-400 p-4 rounded-lg shadow-sm" style={{maxWidth: '400px', margin: '0 auto'}}>
          <div className="flex items-center">
            <div className="flex-shrink-0">
              <svg className="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
              </svg>
            </div>
            <div className="mr-3">
              <p className="text-sm font-medium text-green-800">
                {successMessage}
              </p>
            </div>
            <button
              onClick={() => setSuccessMessage('')}
              className="mr-auto text-green-400 hover:text-green-600"
            >
              <svg className="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fillRule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clipRule="evenodd" />
              </svg>
            </button>
          </div>
        </div>
      )}

      {/* Error Message */}
      {errorMessage && (
        <div className="absolute top-4 left-4 right-4 bg-red-50 border-r-4 border-red-400 p-4 rounded-lg shadow-sm" style={{maxWidth: '400px', margin: '0 auto'}}>
          <div className="flex items-center">
            <div className="flex-shrink-0">
              <svg className="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clipRule="evenodd" />
              </svg>
            </div>
            <div className="mr-3">
              <p className="text-sm font-medium text-red-800">
                {errorMessage}
              </p>
            </div>
            <button
              onClick={() => setErrorMessage('')}
              className="mr-auto text-red-400 hover:text-red-600"
            >
              <svg className="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fillRule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clipRule="evenodd" />
              </svg>
            </button>
          </div>
        </div>
      )}

      {/* Breadcrumb Navigation */}
      <div className="absolute top-4 right-4 flex items-center space-x-2 space-x-reverse">
        <a href="#" className="text-gray-600 hover:text-gray-800 cursor-pointer text-sm">الرئيسية</a>
        <svg className="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
        </svg>
        <a href="#" className="text-gray-600 hover:text-gray-800 cursor-pointer text-sm">الحساب</a>
        <svg className="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
        </svg>
        <a href="#" className="hover:underline cursor-pointer text-sm"
           style={{color: '#8B2D4F'}}>إنشاء حساب</a>
      </div>

      <div className="bg-white rounded-xl shadow-lg p-8 w-full max-w-md" style={{boxShadow: '0 4px 6px rgba(0, 0, 0, 0.1)'}}>
        <h1 className="text-2xl font-bold text-center mb-8 text-gray-900" style={{fontFamily: 'Arial, sans-serif'}}>
          إنشاء حساب جديد
        </h1>
        
        <form onSubmit={handleSubmit} className="space-y-6">
          {/* Gender Selection */}
          <div className="flex items-center space-x-6 space-x-reverse mb-6">
            <label className="text-gray-700 font-medium">الجنس:</label>
            <div className="flex items-center space-x-6 space-x-reverse">
              <label className="flex items-center cursor-pointer">
                <input
                  type="radio"
                  name="gender"
                  value="Male"
                  checked={formData.gender === 'Male'}
                  onChange={handleInputChange}
                  className="ml-2 w-4 h-4"
                  style={{accentColor: '#8B2D4F'}}
                />
                <span className="mr-2 text-gray-700">ذكر</span>
              </label>
              <label className="flex items-center cursor-pointer">
                <input
                  type="radio"
                  name="gender"
                  value="Female"
                  checked={formData.gender === 'Female'}
                  onChange={handleInputChange}
                  className="ml-2 w-4 h-4"
                  style={{accentColor: '#8B2D4F'}}
                />
                <span className="mr-2 text-gray-700">أنثى</span>
              </label>
            </div>
          </div>

          {/* Name Fields */}
          <div className="grid grid-cols-2 gap-4 mb-6">
            <div>
              <input
                type="text"
                name="first_name"
                placeholder="الاسم الأول"
                value={formData.first_name}
                onChange={handleInputChange}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all"
                style={{borderColor: '#8B2D4F', borderRadius: '8px'}}
              />
            </div>
            <div>
              <input
                type="text"
                name="last_name"
                placeholder="اسم العائلة"
                value={formData.last_name}
                onChange={handleInputChange}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all"
                style={{borderColor: '#8B2D4F', borderRadius: '8px'}}
              />
            </div>
          </div>

          {/* Country and City */}
          <div className="grid grid-cols-2 gap-4 mb-6">
            <div>
              <select
                name="country"
                value={formData.country}
                onChange={handleInputChange}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all"
                style={{borderColor: '#8B2D4F', borderRadius: '8px'}}
              >
                {countries.map(country => (
                  <option key={country} value={country}>{country}</option>
                ))}
              </select>
            </div>
            <div>
              <select
                name="city"
                value={formData.city}
                onChange={handleInputChange}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all"
                style={{borderColor: '#8B2D4F', borderRadius: '8px'}}
              >
                {cities[formData.country]?.map(city => (
                  <option key={city} value={city}>{city}</option>
                ))}
              </select>
            </div>
          </div>

          {/* Email */}
          <div className="mb-6">
            <input
              type="email"
              name="email"
              placeholder="البريد الإلكتروني"
              value={formData.email}
              onChange={handleInputChange}
              className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all"
              style={{borderColor: '#8B2D4F', borderRadius: '8px'}}
            />
          </div>

          {/* Password */}
          <div className="relative mb-6">
            <input
              type={showPassword ? "text" : "password"}
              name="password"
              placeholder="كلمة المرور"
              value={formData.password}
              onChange={handleInputChange}
              className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 pr-12 transition-all"
              style={{borderColor: '#8B2D4F', borderRadius: '8px'}}
            />
            <button
              type="button"
              onClick={() => setShowPassword(!showPassword)}
              className="absolute inset-y-0 left-0 flex items-center px-3 text-gray-400 hover:text-gray-600 transition-colors"
            >
              {showPassword ? <EyeOff size={20} /> : <Eye size={20} />}
            </button>
          </div>

          {/* Submit Button */}
          <button
            type="submit"
            className="w-full text-white py-3 rounded-lg font-semibold hover:opacity-90 transition-all duration-200 cursor-pointer shadow-md"
            style={{backgroundColor: '#8B2D4F', borderRadius: '8px'}}
          >
            إنشاء حساب
          </button>
        </form>

        {/* Social Login */}
        <div className="mt-8">
          <div className="relative">
            <div className="absolute inset-0 flex items-center">
              <div className="w-full border-t border-gray-300"></div>
            </div>
            <div className="relative flex justify-center text-sm">
              <span className="px-4 bg-white text-gray-500">أو تسجيل من خلال</span>
            </div>
          </div>

          <div className="mt-6 flex justify-center space-x-4 space-x-reverse">
            <button className="flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all duration-200 cursor-pointer shadow-sm" style={{width: '165px', borderRadius: '8px'}}>
              <svg className="w-5 h-5 ml-2" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
              </svg>
              <span className="text-gray-700">جوجل</span>
            </button>

            <button 
              className="flex items-center justify-center px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all duration-200 cursor-pointer shadow-sm"
              style={{width: '165px', borderRadius: '8px',marginRight: '20px'}}
            >
              <svg className="w-5 h-5 ml-2" fill="#1877F2" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
              <span className="text-gray-700">فيس بوك</span>
            </button>
          </div>
        </div>

        {/* Login Link */}
        <div className="mt-8 text-center">
          <span className="text-gray-600">لديك حساب بالفعل؟ </span>
          <a href="#" className="font-semibold hover:underline transition-colors" style={{color: '#8B2D4F'}}>
            سجل دخول
          </a>
        </div>
      </div>
    </div>
  );
};

export default CreateAccountForm;
