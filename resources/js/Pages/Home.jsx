import Header from "../Components/Header";
import AppLayout from "../Layout/AppLayout";
export default function Home() {
    return (
        <AppLayout>
            {({locale , translation})=> (
                    <Header locale={locale} translation={translation}/>
                )
            }
        </AppLayout>
    );
}
