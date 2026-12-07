// Program, który trzyma informacje o wydatkach i sumuje je. Program porównuje wydatki do wskazanego przychodu.

#include <iostream>
using namespace std;

int wybierzOpcje() {
    int wybor;
    cout << "Wybor: ";
    cin >> wybor;
    if (wybor >= 0 && wybor <= 3) {
        return wybor;
    }
    else {
        return -1;
    }
}

void menu() {
    // 1. dodaj koszt
    // 2. pokaż koszty
    // 3. porównaj z przychodem
    // 0. wyjdź
    cout << "1. dodaj koszt" << endl;
    cout << "2. pokaz koszty" << endl;
    cout << "3. porownaj z przychodem" << endl;
    cout << "0. wyjdz" << endl;

}

int main()
{
    int wybor;
    menu();
    wybor = wybierzOpcje();
    if (wybor != -1) {
        cout << "Tutaj bedzie jakas opcja";
    }
    else {
        cout << "Bledna opcja";
    }
}