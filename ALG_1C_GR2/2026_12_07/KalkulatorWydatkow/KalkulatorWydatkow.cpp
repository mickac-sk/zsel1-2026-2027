// Program, który trzyma informacje o wydatkach i sumuje je. Program porównuje wydatki do wskazanego przychodu.

#include <iostream>
#include <cstdlib>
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
                    cout << "Dodawanie nowego kosztu:" << endl;
                    cout << "Podaj koszt: ";
                    double koszt;
                    cin >> koszt;
                    sumaKosztow = dodajKoszt(sumaKosztow, koszt);
                    system("cls");
                    break;
                case 2:
                    cout << "Suma kosztow: " << sumaKosztow << " zl" << endl;
                    system("pause");
                    system("cls");
                    break;
                case 3:
                    cout << "Podaj przychod: ";
                    double przychod;
                    cin >> przychod;
                    double wynik = przychod - sumaKosztow;
                    if (wynik >= 0) {
                        cout << "Zysk: " << wynik << " zl" << endl;
                    }
                    else {
                        cout << "Strata: " << wynik * -1 << " zl" << endl;
                    }
                    system("pause");
                    system("cls");
                    break;
            }
        }
        else {
            cout << "Bledna opcja" << endl;
        }
    } while (wybor != 0);
}