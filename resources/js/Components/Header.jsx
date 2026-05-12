
import HeaderButtonToggleLanguage from "./HeaderButtonToggleLanguage";
import HeaderList from "./HeaderList";
export default function Header({locale , translation}) {
    return (
        <div className="w-full mt-5 h-20 shadow-md flex justify-evenly">
            <HeaderButtonToggleLanguage locale={locale} translation={translation}/>
            <HeaderList locale={locale} translation={translation} />
        </div>
    );
}
