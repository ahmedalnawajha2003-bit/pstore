import { usePage } from "@inertiajs/react";
import axios from "axios";
import { useEffect, useState } from "react";

export default function AppLayout({ children }){

    const {locale} = usePage().props;
    const [translation, setTranslation] = useState({});

    useEffect(() => {
        axios.get('/translations').then(response =>setTranslation(response.data))
        document.documentElement.dir = locale === 'ar' ? 'rtl' : 'ltr';
    }, [locale]);

    return(
        <>
            {children({locale , translation})}
        </>
    );
}
