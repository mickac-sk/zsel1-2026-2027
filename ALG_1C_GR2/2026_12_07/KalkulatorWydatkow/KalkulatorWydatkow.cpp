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

double dodajKoszt(double obecnaSuma, double nowyKoszt) {
    double nowaSuma = obecnaSuma + nowyKoszt;
    return nowaSuma;
}

int main()
{
    int wybor;
    double sumaKosztow = 0;
    do {
        menu();
        wybor = wybierzOpcje();
        if (wybor != -1) {
            switch (wybor) {
                case 1:
                    cout << "Wybor 1" << endl;
                    break;
                case 2:
                    cout << "Wybor 2" << endl;
                    break;
                case 3:
                    cout << "Wybor 3" << endl;
                    break;
            }
        }
        else {
            cout << "Bledna opcja" << endl;
        }
    } while (wybor != 0);
}