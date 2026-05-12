import { useEffect, useState } from "react";
import SvgArrowDown from "./SvgArrowDown";
import SvgArrowUp from "./SvgArrowUp";
import { router } from "@inertiajs/react";

export default function HeaderButtonToggleLanguage({locale , translation}) {
    const [mainButton, setMainButton] = useState(false);

    function toggleLanguage(selectedLanguage){
        router.get(`/language/toggle/${selectedLanguage}`);
        setMainButton(false);
    }

    return(
        <>
            {/* Main Button */}
            <button onClick={()=>setMainButton(!mainButton)} className="flex items-center space-x-1 rtl:space-x-reverse">
                <div className="mx-2">{locale === 'en' ? 'En' : 'Ar'}</div>
                {mainButton ? <SvgArrowDown /> : <SvgArrowUp />}
            </button>

            {/* List */}
            {mainButton && (
                <div className="absolute top-22 w-80 h-89 p-4 rounded-lg shadow-lg bg-white border border-gray-100 z-50 rtl:text-right">
                    <label className="mx-2 mb-2 block">{translation.language}</label>
                    <select
                        onChange={(e)=>toggleLanguage(e.target.value)}
                        defaultValue={locale}
                        className="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-900 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer hover:border-gray-300 transition"
                    >
                        <option value="ar">{translation.arabic}</option>
                        <option value="en">{translation.english}</option>
                    </select>
                </div>
            )}

        </>
    );
}
